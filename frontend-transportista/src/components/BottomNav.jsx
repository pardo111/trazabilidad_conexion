const HomeIcon = ({ className }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house-icon lucide-house">
      <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
      <path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
  </svg>
);

const LotesIcon = ({ className }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
      <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/>
      <path d="M12 22V12"/><polyline points="3.29 7 12 12 20.71 7"/>
      <path d="m7.5 4.27 9 5.15"/>
  </svg>
);

const AddIcon = ({ className }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus">
      <circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/>
  </svg>
);

const ReportIcon = ({ className }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-column-icon lucide-chart-column">
      <path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/>
      <path d="M13 17V5"/><path d="M8 17v-3"/>
  </svg>
);

const EyeIcon = ({ className }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye-icon lucide-eye">
      <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
      <circle cx="12" cy="12" r="3"/>
  </svg>
);

const SettingsIcon = ({ className }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings-icon lucide-settings">
      <path d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915"/>
      <circle cx="12" cy="12" r="3"/>
  </svg>
);

export default function BottomNav({ currentView, setCurrentView }) {
  const baseBtn = "flex flex-col items-center text-xs font-semibold transition-all";

  const active = "text-green-600";
  const inactive = "text-gray-500 hover:text-gray-700";

  return (
    <nav className="fixed bottom-0 left-0 right-0 bg-white border-t border-green-700 shadow-lg z-50">
      <div className="flex justify-around items-center h-14">

        {/* INICIO */}
        <button
          onClick={() => setCurrentView("home")}
          className={`${baseBtn} ${currentView === "home" ? active : inactive}`}
        >
          <HomeIcon className="w-5 h-5" />
          Inicio
        </button>

        {/* LOTES */}
        <button
          onClick={() => setCurrentView("lotes")}
          className={`${baseBtn} ${currentView === "lotes" ? active : inactive}`}
        >
          <LotesIcon className="w-5 h-5" />
          Lotes
        </button>

        {/* REGISTRAR */}
        <button
          onClick={() => setCurrentView("registrar")}
          className={`${baseBtn} ${currentView === "registrar" ? active : inactive}`}
        >
          <AddIcon className="w-5 h-5" />
          Registrar
        </button>

        {/* REPORTES */}
        <button
          onClick={() => setCurrentView("reportes")}
          className={`${baseBtn} ${currentView === "reportes" ? active : inactive}`}
        >
          <ReportIcon className="w-5 h-5" />
          Reportes
        </button>

        {/* AJUSTES */}
        <button
          onClick={() => setCurrentView("settings")}
          className={`${baseBtn} ${currentView === "settings" ? active : inactive}`}
        >
          <SettingsIcon className="w-5 h-5" />
          Ajustes
        </button>

      </div>
    </nav>
  );
}
