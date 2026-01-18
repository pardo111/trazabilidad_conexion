import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import DashboardTransport from "./components/DashboardTransport";

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        {/* Redirección inicial */}
        <Route path="/" element={<Navigate to="/transport" replace />} />

        {/* Dashboard Administrador */}
        <Route path="/transport" element={<DashboardTransport />} />

        {/* Página no encontrada */}
        <Route
          path="*"
          element={
            <div style={{
              display: "flex",
              justifyContent: "center",
              alignItems: "center",
              height: "100vh",
              fontSize: "24px",
              fontWeight: "bold"
            }}>
              Página no encontrada
            </div>
          }
        />
      </Routes>
    </BrowserRouter>
  );
}
