const IconRol = ({ className, size = 20 }) => (
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check-icon lucide-circle-check">
        <circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>
      </svg>
);

const IconProducto = ({ className, size = 20 }) => (
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="blue" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
        <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/>
        <path d="M12 22V12"/><polyline points="3.29 7 12 12 20.71 7"/><path d="m7.5 4.27 9 5.15"/>
    </svg>
);
      
const IconAlerta = ({ className, size = 20 }) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="red" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-alert-icon lucide-circle-alert">
      <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/>
      <line x1="12" x2="12.01" y1="16" y2="16"/>
  </svg>
);

const configPorTipo = {
  rol: {
    icon: IconRol,
    bg: "bg-green-100",
    color: "text-green-600",
  },
  producto: {
    icon: IconProducto,
    bg: "bg-blue-100",
    color: "text-blue-600",
  },
  alerta: {
    icon: IconAlerta,
    bg: "bg-red-100",
    color: "text-red-600",
  },
};

export default function ActividadReciente({ data }) {
  return (
    <div className="bg-white rounded-xl p-6 shadow-sm">
      <h2 className="font-semibold mb-4">Actividades recientes</h2>

      <ul className="space-y-5">
        {data.map((item, index) => {
          const config = configPorTipo[item.tipo];
          const Icon = config.icon;

          return (
            <li key={index} className="flex gap-4 items-start">
              {/* ICONO */}
              <div
                className={`w-10 h-10 rounded-full flex items-center justify-center ${config.bg}`}
              >
                <Icon className={config.color} size={20} />
              </div>

              {/* TEXTO */}
              <div className="flex-1">
                <p className="font-semibold text-gray-800">
                  {item.descripcion}
                </p>

                <p className="text-sm text-gray-700">
                  Fecha: {item.fecha}
                </p>

                {item.responsable && (
                  <p className="text-sm text-gray-600">
                    Responsable: {item.responsable}
                  </p>
                )}

                {item.lote && (
                  <p className="text-sm text-gray-600">
                    Lote: "{item.lote}"
                  </p>
                )}

                <p className="text-xs text-gray-400 mt-1">
                  {item.tiempo}
                </p>
              </div>
            </li>
          );
        })}
      </ul>
    </div>
  );
}