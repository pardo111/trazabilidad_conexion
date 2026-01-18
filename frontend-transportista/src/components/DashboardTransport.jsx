import { useEffect, useState } from "react";
import api from "../services/api";

import HeaderTransport from "./HeaderTransport";
import BottomNav from "./BottomNav";
import StatCard from "./StatCard";
import MetricCard from "./MetricCard";
import EstadoEnvios from "./EstadoEnvios";
import ProximosEnvios from "./ProximosEnvios";
import ActividadReciente from "./ActividadReciente";
import AccionesRapidas from "./AccionesRapidas";
import SettingsTransport from "./SettingsTransport";

export default function DashboardTransport() {
  const [stats, setStats] = useState(null);

   const [currentView, setCurrentView] = useState("home");

  useEffect(() => {
  setTimeout(() => {
    setStats({
      transportNombre: "Gerson",
      resumenCards: [
        { tipo: "asignado", title: "Envíos Asignados", value: 18},
        { tipo: "transito", title: "En Tránsito", value: 7},
        { tipo: "entregado", title: "Entregados", value: 11}
      ],
      estadoEnvios: [
        { nombre: "En Transito", envios: 7, porcentaje: 60, color: "bg-yellow-400"},
        { nombre: "Pendientes", envios: 5, porcentaje: 30, color: "bg-blue-500"},
        { nombre: "Entregados", envios: 6, porcentaje: 10, color: "bg-green-500"}
      ],
      proximosEnvios: [
        { tipo: "cafe", cultivo: "Café Premiun", lote: 245, fecha: "Hoy 14:00 pm" },
        { tipo: "maiz", cultivo: "Maíz Amarillo", lote: 312, fecha: "Mañana 09:30 am" },
        { tipo: "cana", cultivo: "Caña de Azúcar", lote: 198, fecha: "Lunes 22/12/2025" }
      ],
      metricas: [
        {tipo: "kilometros", title: "Kilometros Recorridos", value: "1.240"},
        {tipo: "entregas", title: "Entregas a Tiempo", value: "95%"},
        {tipo: "incidentes", title: "Incidentes Reportados", value: "2"}
      ],
      actividad: [
        {
          tipo: "rol",
          descripcion: "Entrega completada",
          fecha: "2025-12-15",
          lote: "Lote #120 – Café Premium",
          tiempo: "Hace 3 horas",
        },
        {
          tipo: "producto",
          descripcion: "Envío iniciado",
          fecha: "2025-12-18",
          lote: "Lote #245 – Café Premium",
          tiempo: "Hace 1 día",
        }
      ]
    });
  }, 1000);
}, []);

  if (!stats) return <p className="p-6">Cargando dashboard...</p>;

  return (
    <div className="min-h-screen bg-gray-50">
      <HeaderTransport />

      <main className="flex-1 p-6 space-y-6 pb-20">
        {currentView === "home" && (
          <>
                {/* Bienvenida */}
              
                <h1 className="text-3xl font-semibold px-4">
                  Bienvenido, {stats.transportNombre}

                  <p className="text-sm text-gray-400 px-0 pt-2">
                    Resumen general del sistema de trazabilidad agrícola.
                  </p>
                </h1>
                

              {/* Cards */}
              <div className="grid grid-cols-3 md:grid-cols-3 gap-4">
                {stats.resumenCards.map((card, index) => (
                  <StatCard key={index} tipo={card.tipo} title={card.title} value={card.value} />
                ))}
              </div>

              <EstadoEnvios data={stats.estadoEnvios} />
              <ProximosEnvios data={stats.proximosEnvios} />

              <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                {stats.metricas.map((item, index) => (
                  <MetricCard
                    key={index}
                    tipo={item.tipo}
                    title={item.title}
                    value={item.value}
                  />
                ))}
              </div>

              <ActividadReciente data={stats.actividad} />
          </>
        )}

        {currentView === "settings" && <SettingsTransport />}
      </main>

      <BottomNav 
        currentView={currentView}
        setCurrentView={setCurrentView}
      />
    </div>
  );
}
