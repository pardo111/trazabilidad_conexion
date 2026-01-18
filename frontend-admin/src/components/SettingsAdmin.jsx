export default function SettingsAdmin() {
  return (
    <>
        <div>
          <h1 className="text-3xl font-semibold px-4">Configuración</h1>
          <p className="text-sm text-gray-500 px-4 pt-2">
            Administra tu perfil y preferencias del sistema
          </p>
        </div>

        <div className="max-w-3xl space-y-6">

          {/* Información Personal */}
          <Section title="Información Personal" subtitle="Actualiza tu información de perfil">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <Input label="Nombre completo" defaultValue="Juan Pérez" />
              <Input label="Correo electrónico" type="email" defaultValue="juan.perez@example.com" />
              <Input label="Teléfono" defaultValue="+506 8888-8888" />
              <Input label="Nombre de finca / empresa" defaultValue="Finca El Roble" />
            </div>

            <Input label="Dirección" defaultValue="Valle Central, Costa Rica" />

            <div className="flex gap-3 pt-4">
              <button className="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Guardar Cambios
              </button>
              <button className="border px-4 py-2 rounded-md">
                Cancelar
              </button>
            </div>
          </Section>

          {/* Seguridad */}
          <Section title="Seguridad" subtitle="Administra la seguridad de tu cuenta">
            <Input label="Contraseña actual" type="password" />
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <Input label="Nueva contraseña" type="password" />
              <Input label="Confirmar contraseña" type="password" />
            </div>

            <button className="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
              Cambiar Contraseña
            </button>
          </Section>

          {/* Notificaciones */}
          <Section title="Notificaciones" subtitle="Configura cómo quieres recibir notificaciones">
            <Toggle label="Notificaciones por correo" desc="Actualizaciones sobre tus lotes" />
            <Toggle label="Alertas de cosecha" desc="Aviso cuando un lote esté listo" />
            <Toggle label="Reportes semanales" desc="Resumen semanal" />
            <Toggle label="Notificaciones del sistema" desc="Mantenimiento y actualizaciones" />
          </Section>

          {/* Zona de Peligro */}
          <div className="bg-white border border-red-200 rounded-xl">
            <div className="border-red-200 px-6 py-4">
              <h2 className="text-red-600 font-semibold">Zona de Peligro</h2>
              <p className="text-sm text-red-500">
                Acciones irreversibles relacionadas con tu cuenta
              </p>
            </div>

            <div className="p-6">
              <div className="flex justify-between items-center bg-red-50 border border-red-200 p-4 rounded-lg">
                <div>
                  <p className="font-medium text-red-900">Eliminar cuenta</p>
                  <p className="text-sm text-red-700">Esta acción no se puede deshacer</p>
                </div>
                <button className="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                  Eliminar
                </button>
              </div>
            </div>
          </div>

        </div>
    </>
  );
}


function Section({ title, subtitle, children }) {
  return (
    <div className="bg-white rounded-xl">
      <div className="px-6 py-4">
        <h2 className="font-semibold text-lg">{title}</h2>
        <p className="text-sm text-gray-500">{subtitle}</p>
      </div>
      <div className="p-6 space-y-4">{children}</div>
    </div>
  );
}

function Input({ label, type = "text", defaultValue }) {
  return (
    <div>
      <label className="text-sm font-medium">{label}</label>
      <input
        type={type}
        defaultValue={defaultValue}
        className="mt-1 w-full  rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none"
      />
    </div>
  );
}

function Toggle({ label, desc }) {
  return (
    <div className="flex justify-between items-center  py-3">
      <div>
        <p className="font-medium">{label}</p>
        <p className="text-sm text-gray-500">{desc}</p>
      </div>
      <input type="checkbox" className="accent-green-600 w-5 h-5" defaultChecked />
    </div>
  );
}
