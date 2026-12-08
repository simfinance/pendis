import { useEffect, useRef, useState } from "react";
import { useAuth } from "@/context/AuthContext";
import { BNPB_EMBLEM_SRC } from "@/components/BrandLogo";
import {
  Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription,
} from "@/components/ui/dialog";
import { Eye, EyeOff, Loader2, User, Lock, ArrowRight, Check, ChevronDown } from "lucide-react";

const REMEMBER_KEY = "warlog.remember_email";
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const MAP_SRC = `${process.env.PUBLIC_URL || ""}/brand/indonesia-network.svg`;

/** Thin diagonal gold ornaments cutting the page corners. */
function CornerOrnament({ position = "tl" }) {
  const tl = position === "tl";
  return (
    <svg
      aria-hidden="true"
      viewBox="0 0 520 520"
      className={`pointer-events-none absolute w-[300px] h-[300px] sm:w-[420px] sm:h-[420px] lg:w-[520px] lg:h-[520px] ${
        tl ? "top-0 left-0" : "bottom-0 right-0 rotate-180"
      }`}
    >
      <defs>
        <linearGradient id={`goldEdge-${position}`} x1="0" y1="1" x2="1" y2="0">
          <stop offset="0%" stopColor="#D4AF37" stopOpacity="0.15" />
          <stop offset="45%" stopColor="#E8C86A" stopOpacity="0.95" />
          <stop offset="100%" stopColor="#D4AF37" stopOpacity="0.15" />
        </linearGradient>
      </defs>
      <line x1="0" y1="300" x2="300" y2="0" stroke={`url(#goldEdge-${position})`} strokeWidth="2.5" />
      <line x1="0" y1="392" x2="392" y2="0" stroke={`url(#goldEdge-${position})`} strokeWidth="1.2" opacity="0.55" />
    </svg>
  );
}

export function LoginView() {
  const { login } = useAuth();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [showPassword, setShowPassword] = useState(false);
  const [remember, setRemember] = useState(false);
  const [fieldErrors, setFieldErrors] = useState({});
  const [error, setError] = useState("");
  const [busy, setBusy] = useState(false);
  const [forgotOpen, setForgotOpen] = useState(false);
  const emailRef = useRef(null);
  const passwordRef = useRef(null);

  // "Remember me" stores ONLY the identifier on this device — the session itself
  // stays a server-managed http-only cookie and is never written to storage.
  useEffect(() => {
    try {
      const saved = window.localStorage.getItem(REMEMBER_KEY);
      if (saved) {
        setEmail(saved);
        setRemember(true);
      }
    } catch {
      /* storage unavailable — ignore */
    }
  }, []);

  const validate = () => {
    const errs = {};
    if (!email.trim()) errs.email = "Username / email wajib diisi.";
    else if (!EMAIL_RE.test(email.trim())) errs.email = "Format email dinas tidak valid.";
    if (!password) errs.password = "Kata sandi wajib diisi.";
    return errs;
  };

  const submit = async (e) => {
    e.preventDefault();
    setError("");
    const errs = validate();
    setFieldErrors(errs);
    if (errs.email) { emailRef.current?.focus(); return; }
    if (errs.password) { passwordRef.current?.focus(); return; }

    setBusy(true);
    const res = await login(email.trim(), password);
    setBusy(false);
    if (!res.ok) {
      setError(res.error);
      passwordRef.current?.focus();
      return;
    }
    try {
      if (remember) window.localStorage.setItem(REMEMBER_KEY, email.trim());
      else window.localStorage.removeItem(REMEMBER_KEY);
    } catch {
      /* storage unavailable — ignore */
    }
  };

  const fieldWrap =
    "relative rounded-xl bg-[#0A2148]/70 border transition-colors focus-within:border-[#D4AF37] " +
    "focus-within:ring-2 focus-within:ring-[#D4AF37]/25";
  const fieldInput =
    "w-full h-[54px] bg-transparent pl-12 pr-4 text-[15px] text-white placeholder:text-slate-400/90 " +
    "outline-none rounded-xl";

  return (
    <div
      className="relative min-h-screen w-full overflow-hidden text-white font-[Inter] flex flex-col"
      data-testid="login-view"
      style={{
        backgroundImage:
          "radial-gradient(1100px 620px at 26% 42%, #123566 0%, rgba(18,53,102,0) 62%), " +
          "radial-gradient(900px 520px at 82% 22%, #10305C 0%, rgba(16,48,92,0) 60%), " +
          "linear-gradient(135deg, #061530 0%, #0B2350 46%, #04102A 100%)",
      }}
    >
      {/* faceted depth */}
      <div
        aria-hidden="true"
        className="absolute inset-0 pointer-events-none"
        style={{
          backgroundImage:
            "linear-gradient(118deg, rgba(0,0,0,0.34) 0%, rgba(0,0,0,0) 26%), " +
            "linear-gradient(298deg, rgba(0,0,0,0.34) 0%, rgba(0,0,0,0) 26%), " +
            "linear-gradient(160deg, rgba(255,255,255,0.035) 0%, rgba(255,255,255,0) 40%)",
        }}
      />
      <CornerOrnament position="tl" />
      <CornerOrnament position="br" />

      {/* Nusantara logistics network */}
      <img
        src={MAP_SRC}
        alt=""
        aria-hidden="true"
        draggable={false}
        className="hidden lg:block absolute left-[-4%] bottom-[4%] w-[62%] max-w-[1000px] opacity-90 pointer-events-none select-none"
        data-testid="login-map-art"
      />

      <main className="relative flex-1 w-full max-w-[1500px] mx-auto px-6 sm:px-10 lg:px-14 py-10 lg:py-8 grid grid-cols-1 lg:grid-cols-[1.05fr_0.95fr] items-center gap-10 lg:gap-8">
        {/* ================= BRAND ================= */}
        <section className="relative flex flex-col items-center text-center lg:pb-[16vh]">
          <img
            src={BNPB_EMBLEM_SRC}
            alt="Logo Badan Nasional Penanggulangan Bencana (BNPB)"
            draggable={false}
            className="w-[92px] sm:w-[110px] lg:w-[132px] h-auto select-none"
            data-testid="brand-logo-img"
          />
          <div className="mt-3 font-[Outfit] font-extrabold text-white text-[30px] sm:text-[36px] lg:text-[42px] leading-none tracking-[0.16em]">
            BNPB
          </div>

          <div className="mt-7 lg:mt-8">
            <div className="font-[Outfit] font-medium text-white text-[17px] sm:text-[21px] lg:text-[26px] tracking-[0.42em] leading-none pl-[0.42em]">
              RESILIENSI
            </div>
            <h1 className="mt-2.5 font-[Outfit] font-extrabold text-[#D9B14A] text-[30px] sm:text-[40px] lg:text-[50px] leading-[1.05] tracking-tight">
              WARLOG SYSTEM
            </h1>
            <p className="mt-2 font-[Outfit] text-white/90 text-[16px] sm:text-[19px] lg:text-[22px] tracking-wide">
              Warung Logistik BNPB
            </p>
          </div>

          <div className="mt-6 h-px w-24 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent" />

          <p className="mt-6 italic text-slate-300 text-[13px] sm:text-[15px] lg:text-[16px] tracking-wide max-w-md">
            Digital Resilience for National Disaster Logistics
          </p>
        </section>

        {/* ================= LOGIN CARD ================= */}
        <section className="relative flex justify-center lg:justify-center">
          <div
            className="w-full max-w-[470px] rounded-[22px] border border-white/[0.13] bg-white/[0.045] backdrop-blur-xl shadow-[0_40px_90px_-30px_rgba(0,0,0,0.85)] px-7 pt-9 pb-12 sm:px-10 sm:pt-11 sm:pb-14"
            data-testid="login-card"
          >
            <h2 className="font-[Outfit] text-[30px] sm:text-[34px] font-bold tracking-tight text-white leading-none">
              Selamat Datang
            </h2>
            <p className="mt-3 text-[14px] sm:text-[15px] text-slate-300">
              Masuk ke Resiliensi WARLOG System
            </p>

            <form onSubmit={submit} className="mt-8 space-y-4" noValidate>
              {/* Username / Email */}
              <div>
                <label htmlFor="email" className="sr-only">Username / Email</label>
                <div className={`${fieldWrap} ${fieldErrors.email ? "border-red-400/70" : "border-white/[0.13]"}`}>
                  <User size={18} className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" />
                  <input
                    ref={emailRef}
                    id="email"
                    name="email"
                    type="email"
                    autoComplete="username"
                    inputMode="email"
                    value={email}
                    onChange={(e) => {
                      setEmail(e.target.value);
                      if (fieldErrors.email) setFieldErrors((f) => ({ ...f, email: undefined }));
                    }}
                    placeholder="Username / Email"
                    aria-invalid={fieldErrors.email ? "true" : "false"}
                    aria-describedby={fieldErrors.email ? "email-error" : undefined}
                    className={fieldInput}
                    data-testid="login-email-input"
                  />
                </div>
                {fieldErrors.email && (
                  <p id="email-error" className="mt-1.5 text-xs text-red-300" data-testid="login-email-error">
                    {fieldErrors.email}
                  </p>
                )}
              </div>

              {/* Password */}
              <div>
                <label htmlFor="password" className="sr-only">Password</label>
                <div className={`${fieldWrap} ${fieldErrors.password ? "border-red-400/70" : "border-white/[0.13]"}`}>
                  <Lock size={17} className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" />
                  <input
                    ref={passwordRef}
                    id="password"
                    name="password"
                    type={showPassword ? "text" : "password"}
                    autoComplete="current-password"
                    value={password}
                    onChange={(e) => {
                      setPassword(e.target.value);
                      if (fieldErrors.password) setFieldErrors((f) => ({ ...f, password: undefined }));
                    }}
                    placeholder="Password"
                    aria-invalid={fieldErrors.password ? "true" : "false"}
                    aria-describedby={fieldErrors.password ? "password-error" : undefined}
                    className={`${fieldInput} pr-12`}
                    data-testid="login-password-input"
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword((v) => !v)}
                    aria-label={showPassword ? "Sembunyikan kata sandi" : "Tampilkan kata sandi"}
                    aria-pressed={showPassword}
                    className="absolute right-2 top-1/2 -translate-y-1/2 p-2 rounded-lg text-slate-400 hover:text-[#E6C879] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37]/50"
                    data-testid="login-password-toggle"
                  >
                    {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
                {fieldErrors.password && (
                  <p id="password-error" className="mt-1.5 text-xs text-red-300" data-testid="login-password-error">
                    {fieldErrors.password}
                  </p>
                )}
              </div>

              {/* Options */}
              <div className="flex items-center justify-between gap-3 pt-1">
                <label htmlFor="remember" className="flex items-center gap-3 text-[13.5px] text-slate-200 cursor-pointer select-none">
                  <span className="relative inline-flex items-center justify-center h-[22px] w-[22px] shrink-0">
                    <input
                      id="remember"
                      type="checkbox"
                      checked={remember}
                      onChange={(e) => setRemember(e.target.checked)}
                      className={`peer appearance-none h-[22px] w-[22px] rounded-[6px] border-2 cursor-pointer transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37]/50 ${
                        remember
                          ? "bg-[#D4AF37] border-[#D4AF37]"
                          : "bg-transparent border-white/30 hover:border-white/50"
                      }`}
                      data-testid="login-remember-checkbox"
                    />
                    {remember && (
                      <Check size={14} strokeWidth={3.5} className="absolute text-[#0A1F44] pointer-events-none" />
                    )}
                  </span>
                  Remember me
                </label>
                <button
                  type="button"
                  onClick={() => setForgotOpen(true)}
                  className="text-[13.5px] font-medium text-[#D9B14A] hover:text-[#EBCE7B] underline-offset-4 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37]/50 rounded"
                  data-testid="login-forgot-link"
                >
                  Lupa password?
                </button>
              </div>

              {error && (
                <div
                  role="alert"
                  className="text-[13px] text-red-100 bg-red-500/15 border border-red-400/40 rounded-xl px-3.5 py-3"
                  data-testid="login-error"
                >
                  {error}
                </div>
              )}

              <button
                type="submit"
                disabled={busy}
                className="mt-2 w-full h-[54px] rounded-xl bg-gradient-to-r from-[#EBD07A] via-[#DDB74F] to-[#C99A22] hover:from-[#F0D989] hover:via-[#E4C25F] hover:to-[#D4A62C] disabled:opacity-60 disabled:cursor-not-allowed text-[#0A1F44] font-bold text-[14px] tracking-[0.14em] flex items-center justify-center gap-2.5 shadow-[0_12px_30px_-12px_rgba(212,175,55,0.7)] transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B2350]"
                data-testid="login-submit-btn"
              >
                {busy ? (
                  <>
                    <Loader2 size={17} className="animate-spin" />
                    MEMPROSES…
                  </>
                ) : (
                  <>
                    MASUK
                    <ArrowRight size={18} strokeWidth={2.6} />
                  </>
                )}
              </button>
            </form>
          </div>

          {/* Demo accounts — collapsed, outside the card to keep it uncluttered (Fase 1 / data DEMO) */}
          <details
            className="group absolute -bottom-9 left-1/2 -translate-x-1/2 w-full max-w-[470px] text-center"
            data-testid="login-demo-disclosure"
          >
            <summary className="list-none cursor-pointer inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400/80 hover:text-slate-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37]/50 rounded">
              <ChevronDown size={12} className="transition-transform group-open:rotate-180" />
              Akun demo
            </summary>
            <div className="mt-3 rounded-xl border border-white/[0.10] bg-[#08183A]/80 backdrop-blur p-3.5 text-[11px] leading-relaxed text-slate-300 text-left">
              Admin: <span className="font-mono text-slate-200">arieftrisula@gmail.com</span> ·{" "}
              <span className="font-mono text-slate-200">Warlog#Admin2026</span>
              <br />
              Kluster: <span className="font-mono text-slate-200">c1@warlog.go.id</span> …{" "}
              <span className="font-mono text-slate-200">c10@warlog.go.id</span> ·{" "}
              <span className="font-mono text-slate-200">Warlog#2026</span>
            </div>
          </details>
        </section>
      </main>

      {/* ================= FOOTER ================= */}
      <footer className="relative z-10 pb-8 pt-2 px-6 text-center">
        <div className="text-[14px] text-slate-200 tracking-wide">BNPB Republik Indonesia</div>
        <div className="mt-2.5 flex items-center justify-center gap-4">
          <span className="h-px w-16 sm:w-24 bg-gradient-to-r from-transparent to-[#D4AF37]/70" />
          <span className="text-[12.5px] text-slate-300 tracking-wide">
            Resiliensi WARLOG System • 2026
          </span>
          <span className="h-px w-16 sm:w-24 bg-gradient-to-l from-transparent to-[#D4AF37]/70" />
        </div>
      </footer>

      {/* Forgot password — no self-service reset exists yet (no outbound mail service configured) */}
      <Dialog open={forgotOpen} onOpenChange={setForgotOpen}>
        <DialogContent
          className="bg-[#0B2350] border-white/[0.13] text-white sm:max-w-md rounded-2xl"
          data-testid="login-forgot-dialog"
        >
          <DialogHeader>
            <DialogTitle className="font-[Outfit] text-white">Reset Kata Sandi</DialogTitle>
            <DialogDescription className="text-slate-300 leading-relaxed pt-1">
              Reset mandiri belum tersedia. Untuk menjaga integritas akses, kata sandi hanya dapat
              disetel ulang oleh Administrator WARLOG.
            </DialogDescription>
          </DialogHeader>
          <div className="rounded-xl border border-white/[0.10] bg-[#08183A]/70 p-4 text-[13px] text-slate-200 leading-relaxed space-y-2">
            <div className="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B14A]">
              Prosedur
            </div>
            <ol className="list-decimal pl-4 space-y-1.5 text-slate-300">
              <li>Hubungi Administrator WARLOG unit Anda atau Posko TI BNPB.</li>
              <li>Sertakan nama, email dinas, dan organisasi/BPBD Anda untuk verifikasi.</li>
              <li>
                Administrator menyetel ulang kata sandi melalui menu Administrasi — perubahan
                tercatat di Audit Trail.
              </li>
            </ol>
          </div>
          <button
            type="button"
            onClick={() => setForgotOpen(false)}
            className="w-full h-11 rounded-xl bg-gradient-to-r from-[#EBD07A] via-[#DDB74F] to-[#C99A22] text-[#0A1F44] font-bold text-[13px] tracking-[0.14em] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37]"
            data-testid="login-forgot-close"
          >
            MENGERTI
          </button>
        </DialogContent>
      </Dialog>
    </div>
  );
}
