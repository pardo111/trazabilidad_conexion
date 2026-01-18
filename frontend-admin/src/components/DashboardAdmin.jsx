import { useEffect, useState } from "react";
import api from "../services/api";

import HeaderAdmin from "./HeaderAdmin";
import BottomNav from "./BottomNav";
import StatCard from "./StatCard";
import EstadoLotes from "./EstadoLotes";
import ProduccionAnual from "./ProduccionAnual";
import ActividadReciente from "./ActividadReciente";
import AccionesRapidas from "./AccionesRapidas";
import SettingsAdmin from "./SettingsAdmin";

export default function DashboardAdmin() {
  const [stats, setStats] = useState(null);

   const [currentView, setCurrentView] = useState("home");

  useEffect(() => {
  setTimeout(() => {
    setStats({
      adminNombre: "Ariel",
      resumenCards: [
        { tipo: "usuarios", title: "Usuarios Totales", value: 150},
        { tipo: "productores", title: "Productores Totales", value: 90},
        { tipo: "transportistas", title: "Transportistas Totales", value: 20}
      ],
      estadoLotes: [
        { nombre: "Activos", lotes: "600 lotes", porcentaje: 60, color: "bg-yellow-400"},
        { nombre: "En observación", lotes: "80 lotes", porcentaje: 20, color: "bg-blue-500"},
        { nombre: "Completados", lotes: "50 lotes", porcentaje: 15, color: "bg-green-500"},
        { nombre: "En riego", lotes: "20 lotes", porcentaje: 5, color: "bg-orange-500"}
      ],
      produccionAnual: [
        { cultivo: "Café Premiun", toneladas: 80, color: "bg-green-500" },
        { cultivo: "Maíz Amarillo", toneladas: 60, color: "bg-blue-500" },
        { cultivo: "Caña de Azúcar", toneladas: 25, color: "bg-orange-500" }
      ],
      actividad: [
        {
          tipo: "rol",
          descripcion: "Modificación de rol del usuario n° 55",
          fecha: "2025-01-22",
          responsable: "Administrador",
          tiempo: "Hace 2 horas",
        },
        {
          tipo: "producto",
          descripcion: "Nuevo producto registrado",
          fecha: "2025-01-16",
          responsable: "Ana Gomez",
          tiempo: "Hace 5 horas",
        },
        {
          tipo: "alerta",
          descripcion: "Alerta de plagas",
          fecha: "2025-03-15",
          lote: "Lote C",
          tiempo: "Hace 2 días",
        }
      ]
    });
  }, 1000);
}, []);

  if (!stats) return <p className="p-6">Cargando dashboard...</p>;

  return (
    <div className="min-h-screen bg-gray-50">
      <HeaderAdmin />

      <main className="flex-1 p-6 space-y-6 pb-20">
        {currentView === "home" && (
          <>
                {/* Bienvenida */}
              
                <h1 className="text-3xl font-semibold px-4">
                  Bienvenido, {stats.adminNombre}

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

              <EstadoLotes data={stats.estadoLotes} />
              <ProduccionAnual data={stats.produccionAnual} />
              <ActividadReciente data={stats.actividad} />
              <AccionesRapidas />
          </>
        )}

        {currentView === "settings" && <SettingsAdmin />}
      </main>

      <BottomNav 
        currentView={currentView}
        setCurrentView={setCurrentView}
      />
    </div>
  );
}
