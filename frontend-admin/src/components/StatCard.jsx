const IconUsuarios = ({ className, size = 22 }) => (
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-icon lucide-users">
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
        <path d="M16 3.128a4 4 0 0 1 0 7.744"/>
        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
        <circle cx="9" cy="7" r="4"/>
    </svg>
);

const IconProductores = ({ className, size = 22 }) => (
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="blue" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-round-icon lucide-users-round">
        <path d="M18 21a8 8 0 0 0-16 0"/>
        <circle cx="10" cy="8" r="5"/>
        <path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/>
    </svg>
);

const IconTransportistas = ({ className, size = 22 }) => (
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="orange" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-truck-icon lucide-truck">
        <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
        <path d="M15 18H9"/>
        <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
        <circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>
    </svg>
);

const configPorTipo = {
  usuarios: {
    icon: IconUsuarios,
    bg: "bg-green-100",
    color: "text-green-600",
  },
  productores: {
    icon: IconProductores,
    bg: "bg-blue-100",
    color: "text-blue-600",
  },
  transportistas: {
    icon: IconTransportistas,
    bg: "bg-orange-100",
    color: "text-orange-600",
  },
};

export default function StatCard({ tipo, title, value }) {
  const config = configPorTipo[tipo];
  const Icon = config.icon;

  return (
    <div className="bg-white rounded-xl p-4 flex justify-between items-center shadow-sm">
      <div>
        <p className="text-sm text-gray-500">{title}</p>
        <p className="text-2xl font-semibold">{value}</p>
      </div>

      <div
        className={`w-10 h-10 rounded-full flex items-center justify-center ${config.bg}`}
      >
        <Icon className={config.color} size={22} />
      </div>
    </div>
  );
}
