export default function EstadoLotes({ data }) {
  return (
    <div className="bg-white rounded-xl p-6 shadow-sm">
      <div className="flex items-center gap-2">
        <div className="size-5 text-green-600">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            class="lucide lucide-chart-pie-icon lucide-chart-pie"
          >
            <path d="M21 12c.552 0 1.005-.449.95-.998a10 10 0 0 0-8.953-8.951c-.55-.055-.998.398-.998.95v8a1 1 0 0 0 1 1z" />
            <path d="M21.21 15.89A10 10 0 1 1 8 2.83" />
          </svg>
        </div>

        <h2 className="px-2 py-2 font-semibold">Distribución por Estado</h2>
      </div>

      <p className="text-sm text-gray-500 mb-4">
        Estado actual de todos los lotes
      </p>

      <div className="w-full h-12 gap-2 rounded-xl overflow-hidden flex">
        {data.map((estado, index) => (
          <div
            key={index}
            style={{ width: `${estado.porcentaje}%` }}
            className={`${estado.color}  text-white font-semibold text-xm flex items-center justify-center h-full transition-transform duration-300 hover:scale-105 cursor-pointer`}
          >
            {estado.porcentaje}%
          </div>
        ))}
      </div>

      <ul className="mt-6 space-y-3 text-sm">
        {data.map((estado, index) => (
          <li key={index} className="flex items-center justify-between">
            {/* Lado izquierdo */}
            <div className="flex items-center gap-2 font-semibold">
              <span className={`w-3 h-3 rounded-full ${estado.color}`}></span>
              {estado.nombre}
            </div>

            {/* Lado derecho (JUSTIFICADO A LA DERECHA) */}
            <div className="font-semibold text-gray-700 text-right">
              {estado.lotes} lotes ({estado.porcentaje}%)
            </div>
          </li>
        ))}
      </ul>
    </div>
  );
}
