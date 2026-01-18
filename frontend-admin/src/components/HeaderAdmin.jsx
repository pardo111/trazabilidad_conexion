import { useState } from "react";

export default function HeaderAdmin() {
  /*const [openMenu, setOpenMenu] = useState(false);*/

  return (
    <header className="bg-white px-6 py-4 flex justify-between items-center">
      {/* Lado izquierdo */}
      <div className="flex items-center gap-4">
        <div className="w-9 h-9 bg-green-600 rounded-xl flex items-center justify-center text-white font-bold">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-leaf-icon lucide-leaf">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
          </svg>
        </div>
        <div>
          <h3 class="font-semibold">Trazabilidad Agrícola</h3>
          <p class="text-xs text-gray-500">Panel del Administrador</p>
        </div>
      </div>

      {/* Lado derecho */}
      <div class="flex items-center gap-2">
        <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-700">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-icon lucide-users">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
              <path d="M16 3.128a4 4 0 0 1 0 7.744"/>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
              <circle cx="9" cy="7" r="4"/>
          </svg>
        </div>
            <div class="text-sm">
                <p class="font-medium">Ariel Castillo</p>
                <p class="text-xs text-gray-500">Administrador</p>
            </div>
        </div>
    </header>
  );
}
