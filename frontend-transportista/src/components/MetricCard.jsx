export default function MetricCard({ tipo, title, value }) {
  const iconConfig = {
    kilometros: {
      bg: "bg-green-50",
      iconBg: "bg-green-600",
      icon: (
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package2-icon lucide-package-2">
            <path d="M12 3v6"/><path d="M16.76 3a2 2 0 0 1 1.8 1.1l2.23 4.479a2 2 0 0 1 .21.891V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9.472a2 2 0 0 1 .211-.894L5.45 4.1A2 2 0 0 1 7.24 3z"/><path d="M3.054 9.013h17.893"/>
        </svg>
      ),
    },
    entregas: {
      bg: "bg-blue-50",
      iconBg: "bg-blue-600",
      icon: (
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list-icon lucide-clipboard-list">
            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>
        </svg>
      ),
    },
    incidentes: {
      bg: "bg-yellow-50",
      iconBg: "bg-orange-500",
      icon: (
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-x-icon lucide-clipboard-x">
            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m15 11-6 6"/><path d="m9 11 6 6"/>
        </svg>
      ),
    },
  };

  const config = iconConfig[tipo];

  return (
    <div
      className={`rounded-xl p-6 flex flex-col items-center gap-3 ${config.bg}`}
    >
      {/* Icono */}
      <div
        className={`w-12 h-12 text-white rounded-full flex items-center justify-center ${config.iconBg}`}
      >
        {config.icon}
      </div>

      {/* Título */}
      <p className="font-semibold text-center">{title}</p>

      {/* Valor */}
      <p className="text-3xl font-semibold text-gray-900">{value}</p>
    </div>
  );
}
