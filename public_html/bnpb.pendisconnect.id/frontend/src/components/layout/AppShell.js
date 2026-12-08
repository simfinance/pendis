import { useState } from "react";
import { Outlet } from "react-router-dom";
import { TopBar } from "@/components/layout/TopBar";
import { Sidebar } from "@/components/layout/Sidebar";
import { ModeBanner } from "@/components/layout/ModeBanner";

export function AppShell() {
  const [navOpen, setNavOpen] = useState(false);

  return (
    <div className="h-screen flex flex-col bg-[#F8FAFC] text-slate-900">
      <TopBar onMenuClick={() => setNavOpen((v) => !v)} />
      <ModeBanner />
      <div className="flex flex-1 overflow-hidden relative">
        {navOpen && (
          <div
            className="md:hidden absolute inset-0 z-30 bg-slate-900/50"
            onClick={() => setNavOpen(false)}
            data-testid="sidebar-overlay"
          />
        )}
        <Sidebar
          mobileOpen={navOpen}
          onNavigate={() => setNavOpen(false)}
        />
        <main className="flex-1 overflow-y-auto" data-testid="main-content">
          <Outlet />
        </main>
      </div>
    </div>
  );
}
