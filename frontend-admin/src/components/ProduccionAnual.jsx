export default function ProduccionAnual({ data }) {
  const maxToneladas = Math.max(...data.map(item => item.toneladas));

  return (
    <div className="bg-white rounded-xl p-6 shadow-sm">
      <h2 className="font-semibold mb-6">
        Producción Anual por Cultivo (en Toneladas)
      </h2>

      <div className="space-y-6">
        {data.map((item, index) => {
          const porcentaje = (item.toneladas / maxToneladas) * 100;

          return (
            <div key={index}>
              {/* Título y valor */}
              <div className="flex justify-between mb-2 text-sm font-medium">
                <span>{item.cultivo}</span>
                <span>{item.toneladas.toLocaleString()}</span>
              </div>

              {/* Barra */}
              <div className="w-full h-4 bg-gray-200 rounded-full overflow-hidden transition-all hover:opacity-80">
                <div
                  className={`h-full rounded-full ${item.color}`}
                  style={{ width: `${porcentaje}%` }}
                />
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
}
