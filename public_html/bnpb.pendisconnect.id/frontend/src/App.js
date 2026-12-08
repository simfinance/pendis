import "@/App.css";
import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import { AuthProvider, useAuth } from "@/context/AuthContext";
import { ModeProvider } from "@/context/ModeContext";
import { RegionProvider, RegionText } from "@/context/RegionContext";
import { LoginView } from "@/components/auth/LoginView";
import { AppShell } from "@/components/layout/AppShell";
import DashboardNasional from "@/pages/DashboardNasional";
import ResourcePage from "@/pages/ResourcePage";
import PetaPage from "@/pages/PetaPage";
import IntelijenPage from "@/pages/IntelijenPage";
import ResiliensiPage from "@/pages/ResiliensiPage";
import AdministrasiPage from "@/pages/AdministrasiPage";
import IntegrasiPage from "@/pages/IntegrasiPage";
import AuditPage from "@/pages/AuditPage";
import GudangPage from "@/pages/GudangPage";
import InventarisPage from "@/pages/InventarisPage";
import KebutuhanPage from "@/pages/KebutuhanPage";
import AlokasiPage from "@/pages/AlokasiPage";
import DistribusiPage from "@/pages/DistribusiPage";
import ManajemenDistribusiPage from "@/pages/ManajemenDistribusiPage";
import PemetaanSkuPage from "@/pages/PemetaanSkuPage";
import KetidaksesuaianPage from "@/pages/KetidaksesuaianPage";
import NotifikasiPage from "@/pages/NotifikasiPage";
import { Toaster } from "@/components/ui/sonner";
import { Loader2 } from "lucide-react";

function Splash() {
  return (
    <div className="min-h-screen flex items-center justify-center bg-[#0B192C] text-white">
      <Loader2 className="animate-spin mr-3" /> Memuat WARLOG…
    </div>
  );
}

function Protected({ children }) {
  const { user } = useAuth();
  if (user === null) return <Splash />;
  if (!user) return <Navigate to="/login" replace />;
  return children;
}

function LoginGate() {
  const { user } = useAuth();
  if (user === null) return <Splash />;
  if (user) return <Navigate to="/dashboard" replace />;
  return <LoginView />;
}

const badgeCond = (v, ok, mid) => (
  <span className={`px-2 py-0.5 rounded text-xs font-semibold ${v === ok ? "bg-emerald-100 text-emerald-700" : v === mid ? "bg-amber-100 text-amber-700" : "bg-red-100 text-red-700"}`}>{v}</span>
);

function AppRoutes() {
  return (
    <Routes>
      <Route path="/login" element={<LoginGate />} />
      <Route element={<Protected><RegionProvider><ModeProvider><AppShell /></ModeProvider></RegionProvider></Protected>}>
        <Route path="/dashboard" element={<DashboardNasional />} />
        <Route path="/peta" element={<PetaPage />} />
        <Route path="/operasi" element={
          <ResourcePage overline="Operasi" title="Operasi & Kejadian Bencana" resource="events"
            subtitle="Kejadian bencana aktif & pemulihan pada cakupan Anda."
            columns={[
              { key: "public_id", label: "Kode" }, { key: "name", label: "Kejadian" },
              { key: "type", label: "Jenis" },
              { key: "region_code", label: "Wilayah", render: (r) => <RegionText code={r.region_code} name={r.region_name} /> },
              { key: "severity", label: "Tingkat", render: (r) => badgeCond(r.severity, "LOW", "HIGH") },
              { key: "status", label: "Status" },
            ]} />
        } />
        <Route path="/inventaris" element={<InventarisPage />} />
        <Route path="/gudang" element={<GudangPage />} />
        <Route path="/peralatan" element={
          <ResourcePage overline="Sumber Daya" title="Peralatan & Kesiapsiagaan" resource="equipment"
            subtitle="Registri peralatan & kondisi kesiapan."
            columns={[
              { key: "public_id", label: "Kode" }, { key: "type", label: "Jenis" },
              { key: "region_code", label: "Wilayah", render: (r) => <RegionText code={r.region_code} name={r.region_name} /> },
              { key: "condition", label: "Kondisi", render: (r) => badgeCond(r.condition, "READY", "LIMITED") },
            ]} />
        } />
        <Route path="/kebutuhan" element={<KebutuhanPage />} />
        <Route path="/alokasi" element={<AlokasiPage />} />
        <Route path="/distribusi" element={<DistribusiPage />} />
        <Route path="/manajemen-distribusi" element={<ManajemenDistribusiPage />} />
        <Route path="/intelijen" element={<IntelijenPage />} />
        <Route path="/resiliensi" element={<ResiliensiPage />} />
        <Route path="/notifikasi" element={<NotifikasiPage />} />
        <Route path="/administrasi" element={<AdministrasiPage />} />
        <Route path="/integrasi" element={<IntegrasiPage />} />
        <Route path="/pemetaan-sku" element={<PemetaanSkuPage />} />
        <Route path="/ketidaksesuaian" element={<KetidaksesuaianPage />} />
        <Route path="/audit" element={<AuditPage />} />
      </Route>
      <Route path="*" element={<Navigate to="/dashboard" replace />} />
    </Routes>
  );
}

export default function App() {
  return (
    <div className="App">
      <AuthProvider>
        <BrowserRouter>
          <AppRoutes />
        </BrowserRouter>
        <Toaster position="top-right" richColors />
      </AuthProvider>
    </div>
  );
}
