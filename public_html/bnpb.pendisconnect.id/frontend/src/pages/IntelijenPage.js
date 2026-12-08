import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { StatusBadge } from "@/components/StatusBadge";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from "@/components/ui/dialog";
import { toast } from "sonner";
import { Loader2, Bot, ShieldAlert, Sparkles, CheckCircle2, RefreshCw, Bell } from "lucide-react";

const DECISIONS = [
  { value: "ACCEPT", label: "Terima", desc: "Rekomendasi valid apa adanya" },
  { value: "MODIFY", label: "Terima dengan Penyesuaian", desc: "Valid dengan catatan penyesuaian" },
  { value: "REJECT", label: "Tolak", desc: "Rekomendasi ditolak" },
];

export default function IntelijenPage() {
  const { user } = useAuth();
  const canValidate = user?.permissions?.includes("ai.validate");
  const canConfigure = user?.permissions?.includes("alert.configure");
  const [risks, setRisks] = useState([]);
  const [alerts, setAlerts] = useState([]);
  const [alertMeta, setAlertMeta] = useState({ by_severity: {}, rules: [] });
  const [recs, setRecs] = useState([]);
  const [loading, setLoading] = useState(true);
  const [evalBusy, setEvalBusy] = useState(false);
  const [target, setTarget] = useState(null);
  const [decision, setDecision] = useState("ACCEPT");
  const [rationale, setRationale] = useState("");
  const [busy, setBusy] = useState(false);
  const [cfgRule, setCfgRule] = useState(null);
  const [cfgFields, setCfgFields] = useState({ critical: "", warning: "", info: "" });
  const [cfgBusy, setCfgBusy] = useState(false);

  const load = async () => {
    const [r, a, rec] = await Promise.all([
      http.get("/resources/risks").then((x) => x.data.items).catch(() => []),
      http.get("/alerts").then((x) => x.data).catch(() => ({ items: [], by_severity: {}, rules: [] })),
      http.get("/ai/recommendations").then((x) => x.data.items).catch(() => []),
    ]);
    setRisks(r); setAlerts(a.items || []); setAlertMeta({ by_severity: a.by_severity || {}, rules: a.rules || [] }); setRecs(rec); setLoading(false);
  };
  useEffect(() => { load(); }, []);

  const evaluateAlerts = async () => {
    setEvalBusy(true);
    try {
      const { data } = await http.post("/alerts/evaluate");
      setAlerts(data.items || []);
      setAlertMeta({ by_severity: data.by_severity || {}, rules: data.rules || [] });
      toast.success(`Mesin peringatan dijalankan — ${data.evaluation?.generated ?? 0} peringatan aktif`);
    } catch (e) { toast.error(e.response?.data?.detail || "Evaluasi gagal"); }
    finally { setEvalBusy(false); }
  };

  const openValidate = (rec) => { setTarget(rec); setDecision("ACCEPT"); setRationale(""); };

  const openConfig = (rule) => {
    setCfgRule(rule);
    const t = rule.thresholds || {};
    setCfgFields({
      critical: t.critical != null ? String(t.critical) : "",
      warning: t.warning != null ? String(t.warning) : "",
      info: t.info != null ? String(t.info) : "",
    });
  };

  const submitConfig = async () => {
    if (!cfgRule) return;
    setCfgBusy(true);
    try {
      const thresholds = {
        critical: cfgFields.critical === "" ? null : Number(cfgFields.critical),
        warning: cfgFields.warning === "" ? null : Number(cfgFields.warning),
        info: cfgFields.info === "" ? null : Number(cfgFields.info),
      };
      const { data } = await http.put("/alerts/rules/config",
        { rule_code: cfgRule.code, thresholds, note: "Penyesuaian via UI Intelijen" });
      toast.success(`Ambang ${cfgRule.code} diperbarui (versi ${data.config?.version}) — ${data.evaluation?.generated ?? 0} peringatan dievaluasi ulang`);
      setCfgRule(null); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Gagal menyimpan ambang"); }
    finally { setCfgBusy(false); }
  };

  const submitValidation = async () => {
    if (!rationale || rationale.trim().length < 5) { toast.error("Rationale wajib diisi (min. 5 karakter)"); return; }
    setBusy(true);
    try {
      await http.post(`/ai/recommendations/${target.public_id}/validate`, { decision, rationale: rationale.trim() });
      toast.success(`Rekomendasi ${target.public_id} ${decision === "REJECT" ? "ditolak" : "divalidasi"}`);
      setTarget(null); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Validasi gagal"); }
    finally { setBusy(false); }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-intelijen">
      <PageHeader overline="Intelijen & Resiliensi" title="Intelijen Logistik"
        subtitle="Register risiko & peringatan. Rekomendasi AI mengikuti prinsip: AI → Validasi Manusia → Keputusan Berwenang → Aksi → Monitoring." />

      <div className="flex items-start gap-2 mb-6 rounded-md border border-[#FDBA74] bg-orange-50 px-4 py-3 text-sm text-orange-800">
        <Bot size={16} className="mt-0.5 shrink-0" />
        <span><b>Prinsip AI (Fase 5):</b> AI hanya memberi <i>decision support</i>. Tidak ada keputusan berdampak tinggi yang otonom — setiap rekomendasi wajib divalidasi manusia berwenang.</span>
      </div>

      {loading ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <>
          {/* AI Recommendation governance queue */}
          <div className="mb-6" data-testid="ai-recs-panel">
            <div className="flex items-center gap-2 text-sm font-semibold text-slate-600 mb-2"><Sparkles size={15} /> Rekomendasi AI — Antrean Validasi Manusia</div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["ID", "Kebutuhan", "Rekomendasi", "Keyakinan", "Status", "Validasi", "Aksi"].map((h) => (
                    <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
                </tr></thead>
                <tbody>
                  {recs.map((r) => (
                    <tr key={r.public_id} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`ai-rec-row-${r.public_id}`}>
                      <td className="px-4 py-3 font-mono text-xs">{r.public_id}</td>
                      <td className="px-4 py-3 font-mono text-xs">{r.demand_id}</td>
                      <td className="px-4 py-3">
                        <div className="font-medium">{r.recommended_warehouse_name}</div>
                        <div className="text-[11px] text-slate-500 max-w-md">{r.rationale}</div>
                      </td>
                      <td className="px-4 py-3"><span className="px-2 py-0.5 rounded text-xs font-semibold bg-orange-100 text-orange-700">{r.confidence}%</span></td>
                      <td className="px-4 py-3"><StatusBadge value={r.status} testid={`ai-rec-status-${r.public_id}`} /></td>
                      <td className="px-4 py-3 text-xs text-slate-500">
                        {r.validated_by ? (
                          <div>
                            <div className="font-semibold text-slate-600">{r.validation_decision} · {r.validated_by}</div>
                            <div className="text-[11px] max-w-[220px]">{r.validation_note}</div>
                          </div>
                        ) : "—"}
                      </td>
                      <td className="px-4 py-3">
                        {canValidate && r.status === "PENDING" && (
                          <Button size="sm" className="h-7 px-2 bg-[#1E3E62] hover:bg-[#16304D] text-white"
                            data-testid={`ai-validate-btn-${r.public_id}`} onClick={() => openValidate(r)}>
                            <CheckCircle2 size={13} className="mr-1" /> Validasi
                          </Button>
                        )}
                      </td>
                    </tr>
                  ))}
                  {recs.length === 0 && <tr><td colSpan={7} className="px-4 py-6 text-center text-slate-400">Belum ada rekomendasi AI pada cakupan Anda — gunakan tombol “Saran AI” di halaman Alokasi</td></tr>}
                </tbody>
              </table>
            </div>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
          <div>
            <div className="flex items-center gap-2 text-sm font-semibold text-slate-600 mb-2"><ShieldAlert size={15} /> Register Risiko</div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["Kategori", "Keterangan", "Skor", "Status"].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>{risks.map((r, i) => (
                  <tr key={i} className="border-b border-slate-100 last:border-0"><td className="px-4 py-2.5 font-medium">{r.category}</td><td className="px-4 py-2.5 text-slate-600">{r.note}</td>
                  <td className="px-4 py-2.5"><span className={`px-2 py-0.5 rounded text-xs font-semibold ${r.score >= 80 ? "bg-red-100 text-red-700" : "bg-amber-100 text-amber-700"}`}>{r.score}</span></td><td className="px-4 py-2.5 text-xs">{r.status}</td></tr>
                ))}{risks.length === 0 && <tr><td colSpan={4} className="px-4 py-6 text-center text-slate-400">Tidak ada risiko pada cakupan Anda</td></tr>}</tbody>
              </table>
            </div>
          </div>
          <div>
            <div className="flex items-center justify-between gap-2 mb-2 flex-wrap">
              <div className="flex items-center gap-2 text-sm font-semibold text-slate-600"><Bell size={15} /> Peringatan Aktif (Mesin Aturan)</div>
              <div className="flex items-center gap-2 flex-wrap">
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-red-100 text-red-700" data-testid="alert-count-critical">{alertMeta.by_severity?.CRITICAL || 0} CRITICAL</span>
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700" data-testid="alert-count-warning">{alertMeta.by_severity?.WARNING || 0} WARNING</span>
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-sky-100 text-sky-700" data-testid="alert-count-info">{alertMeta.by_severity?.INFO || 0} INFO</span>
                <Button size="sm" variant="outline" className="h-7 px-2 text-[#1E3E62] border-[#1E3E62]/30" disabled={evalBusy} onClick={evaluateAlerts} data-testid="evaluate-alerts-btn">
                  {evalBusy ? <Loader2 size={13} className="animate-spin mr-1" /> : <RefreshCw size={13} className="mr-1" />} Jalankan Ulang
                </Button>
              </div>
            </div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="alerts-panel">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["Tingkat", "Aturan", "Pesan", "Status"].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>{alerts.map((a, i) => (
                  <tr key={i} className="border-b border-slate-100 last:border-0" data-testid={`alert-row-${i}`}><td className="px-4 py-2.5"><span className={`px-2 py-0.5 rounded text-xs font-semibold ${a.severity === "CRITICAL" ? "bg-red-100 text-red-700" : a.severity === "WARNING" ? "bg-amber-100 text-amber-700" : "bg-sky-100 text-sky-700"}`}>{a.severity}</span></td><td className="px-4 py-2.5 text-[11px] font-mono text-slate-500">{a.rule_code || "—"}</td><td className="px-4 py-2.5 text-slate-600">{a.message}</td><td className="px-4 py-2.5 text-xs">{a.status}</td></tr>
                ))}{alerts.length === 0 && <tr><td colSpan={4} className="px-4 py-6 text-center text-slate-400">Tidak ada peringatan pada cakupan Anda</td></tr>}</tbody>
              </table>
            </div>
            {alertMeta.rules?.length > 0 && (
              <div className="mt-2 rounded-md border border-slate-200 bg-slate-50 p-3" data-testid="alert-rules-catalogue">
                <div className="flex items-center justify-between mb-1">
                  <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Katalog Aturan Peringatan</div>
                  {canConfigure && <div className="text-[10px] text-slate-400">Ambang dapat diatur (L1)</div>}
                </div>
                <ul className="space-y-1.5">{alertMeta.rules.map((r) => (
                  <li key={r.code} className="text-xs text-slate-600" data-testid={`alert-rule-${r.code}`}>
                    <div className="flex items-center gap-1.5 flex-wrap">
                      <span className="font-mono text-[10px] px-1.5 py-0.5 rounded bg-white border border-slate-200">{r.code}</span>
                      <span className="font-semibold">{r.name}</span>
                      {r.thresholds && (
                        <span className="text-[10px] font-mono text-slate-500" data-testid={`alert-thresholds-${r.code}`}>
                          CRIT {r.kind === "below" ? "<" : "≥"}{r.thresholds.critical}{r.unit} · WARN {r.kind === "below" ? "<" : "≥"}{r.thresholds.warning}{r.unit}{r.thresholds.info != null ? ` · INFO ${r.kind === "below" ? "<" : "≥"}${r.thresholds.info}${r.unit}` : ""}
                        </span>
                      )}
                      {canConfigure && (
                        <button className="ml-auto text-[10px] font-semibold text-[#1E3E62] underline"
                          data-testid={`alert-config-edit-btn-${r.code}`} onClick={() => openConfig(r)}>Atur</button>
                      )}
                    </div>
                    <div className="mt-0.5 text-[11px] text-slate-500">{r.desc}</div>
                  </li>
                ))}</ul>
              </div>
            )}
          </div>
          </div>
        </>
      )}

      <Dialog open={!!target} onOpenChange={(v) => !v && setTarget(null)}>
        <DialogContent className="bg-white max-w-md" data-testid="ai-validate-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><Sparkles size={18} /> Validasi Rekomendasi AI</DialogTitle></DialogHeader>
          {target && (
            <div className="space-y-3">
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                <div className="font-mono font-semibold text-slate-700">{target.public_id} → {target.demand_id}</div>
                <div className="mt-1">{target.rationale}</div>
                <div className="mt-1 text-[11px] text-slate-500">Keyakinan model: {target.confidence}% · dibuat oleh {target.created_by}</div>
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">Keputusan Validasi (keputusan manusia, final)</label>
                <div className="mt-1 space-y-1.5">
                  {DECISIONS.map((d) => (
                    <label key={d.value} className={`flex items-start gap-2 rounded-md border px-3 py-2 cursor-pointer text-sm ${decision === d.value ? "border-[#1E3E62] bg-[#1E3E62]/5" : "border-slate-200"}`}
                      data-testid={`ai-decision-${d.value.toLowerCase()}`}>
                      <input type="radio" name="ai-decision" className="mt-1" checked={decision === d.value} onChange={() => setDecision(d.value)} />
                      <span><span className="font-semibold">{d.label}</span><span className="block text-[11px] text-slate-500">{d.desc}</span></span>
                    </label>
                  ))}
                </div>
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">Rationale (wajib, dapat diaudit)</label>
                <textarea className="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm min-h-[72px]"
                  value={rationale} onChange={(e) => setRationale(e.target.value)}
                  placeholder="Dasar keputusan validasi…" data-testid="ai-rationale-input" />
              </div>
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setTarget(null)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy} onClick={submitValidation} data-testid="ai-validate-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Simpan Validasi
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* Alert rule threshold configuration (BL-03) — gated by alert.configure (L1) */}
      <Dialog open={!!cfgRule} onOpenChange={(v) => !v && setCfgRule(null)}>
        <DialogContent className="bg-white max-w-md" data-testid="alert-config-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><ShieldAlert size={18} /> Atur Ambang — {cfgRule?.code}</DialogTitle></DialogHeader>
          {cfgRule && (
            <div className="space-y-3">
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                <div className="font-semibold text-slate-700">{cfgRule.name}</div>
                <div className="mt-1">Jenis aturan: {cfgRule.kind === "below" ? "peringatan bila metrik DI BAWAH ambang" : "peringatan bila metrik MENCAPAI ambang"}. Kosongkan INFO untuk menonaktifkan pita INFO.</div>
              </div>
              <div className="grid grid-cols-3 gap-2">
                {[["critical", "CRITICAL", "bg-red-100 text-red-700"], ["warning", "WARNING", "bg-amber-100 text-amber-700"], ["info", "INFO (opsional)", "bg-sky-100 text-sky-700"]].map(([k, label, cls]) => (
                  <div key={k}>
                    <label className={`inline-block text-[10px] font-bold px-1.5 py-0.5 rounded ${cls}`}>{label}</label>
                    <input type="number" min="0" max="100" step="1"
                      className="mt-1 w-full h-9 rounded-md border border-slate-200 px-2 text-sm"
                      value={cfgFields[k]} placeholder={k === "info" ? "—" : ""}
                      onChange={(e) => setCfgFields((f) => ({ ...f, [k]: e.target.value }))}
                      data-testid={`alert-config-input-${k}`} />
                  </div>
                ))}
              </div>
              <div className="text-[11px] text-slate-400">Setiap perubahan membuat versi konfigurasi baru, tercatat di audit (sebelum/sesudah), dan langsung mengevaluasi ulang aturan serta notifikasi CRITICAL.</div>
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setCfgRule(null)}>Batal</Button>
            <Button className="bg-[#1E3E62] hover:bg-[#16304d] text-white" disabled={cfgBusy} onClick={submitConfig} data-testid="alert-config-save">
              {cfgBusy && <Loader2 size={14} className="animate-spin mr-2" />} Simpan Ambang
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
