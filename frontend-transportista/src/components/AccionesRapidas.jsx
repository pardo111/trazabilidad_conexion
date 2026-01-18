export default function AccionesRapidas() {
  return (
    <div className="bg-white rounded-xl p-6 shadow-sm">
      <h2 className="font-semibold mb-4">Acciones Rápidas</h2>

      <div className="flex gap-4 flex-wrap">
        <button onClick={() => setCurrentView("registrar")} className="bg-green-600 text-white px-4 py-2 rounded transition-transform duration-200 hover:scale-105 cursor-pointer">
          Crear Usuario
        </button>
        <button onClick={() => setCurrentView("lotes")} className="bg-blue-600 text-white px-4 py-2 rounded transition-transform duration-200 hover:scale-105 cursor-pointer">
          Registrar Lote
        </button>
        <button onClick={() => setCurrentView("reportes")} className="bg-yellow-500 text-white px-4 py-2 rounded transition-transform duration-200 hover:scale-105 cursor-pointer">
          Ver Reportes
        </button>
      </div>
    </div>
  );
}
