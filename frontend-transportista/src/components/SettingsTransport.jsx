import { useState } from "react";

const UserIcon = () => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user">
    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
    <circle cx="12" cy="7" r="4"/>
  </svg>
);

const ShieldIcon = () => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-icon lucide-shield">
    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
  </svg>
);

const BellIcon = () => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell-icon lucide-bell">
    <path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/>
  </svg>
);

const GlobeIcon = () => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe-icon lucide-globe">
    <circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>
  </svg>
);

export default function SettingsAdmin() {
  // Estado perfil
  const [profile, setProfile] = useState({
    nombre: "",
    email: "",
    telefono: "",
    empresa: "",
    direccion: "",
  });

  // Estado contraseñas
  const [passwords, setPasswords] = useState({
    actual: "",
    nueva: "",
    confirmar: "",
  });

  // Guardar perfil
  const handleSaveProfile = () => {
    if (!profile.nombre || !profile.email) {
      alert("Completa los campos obligatorios");
      return;
    }

    console.log("Perfil enviado:", profile);
    alert("Cambios guardados correctamente");

    // Limpiar inputs
    setProfile({
      nombre: "",
      email: "",
      telefono: "",
      empresa: "",
      direccion: "",
    });
  };

  // Cancelar cambios
  const handleCancelProfile = () => {
    setProfile({
      nombre: "",
      email: "",
      telefono: "",
      empresa: "",
      direccion: "",
    });
  };

  // Cambiar contraseña
  const handleChangePassword = () => {
    if (!passwords.actual || !passwords.nueva) {
      alert("Completa todos los campos");
      return;
    }

    if (passwords.nueva !== passwords.confirmar) {
      alert("Las contraseñas no coinciden");
      return;
    }

    console.log("Contraseña enviada:", passwords);
    alert("Contraseña cambiada correctamente");

    // Limpiar inputs
    setPasswords({
      actual: "",
      nueva: "",
      confirmar: "",
    });
  };

  // Eliminar cuenta
  const handleDeleteAccount = () => {
    if (confirm("¿Estás seguro de eliminar la cuenta?")) {
      console.log("Cuenta eliminada");
    }
  };

  // Opciones de Combobox
  const [region, setRegion] = useState({
    idioma: "es",
    zonaHoraria: "GMT-6",
    unidades: "metrico",
    moneda: "CRC",
  });

  return (
    <>
      {/* Título */}
      <div>
        <h1 className="text-3xl font-semibold px-4">Configuración</h1>
        <p className="text-sm text-gray-500 px-4 pt-2">
          Administra tu perfil y preferencias del sistema
        </p>
      </div>

      <div className="max-w-3xl space-y-6 px-4">
        {/* Información personal */}
        <Section
          title="Información Personal"
          subtitle="Actualiza tu información de perfil"
          icon={UserIcon}
        >
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Input
              label="Nombre completo"
              value={profile.nombre}
              onChange={(e) =>
                setProfile({ ...profile, nombre: e.target.value })
              }
            />

            <Input
              label="Correo electrónico"
              type="email"
              value={profile.email}
              onChange={(e) =>
                setProfile({ ...profile, email: e.target.value })
              }
            />

            <Input
              label="Teléfono"
              value={profile.telefono}
              onChange={(e) =>
                setProfile({ ...profile, telefono: e.target.value })
              }
            />

            <Input
              label="Nombre de finca / empresa"
              value={profile.empresa}
              onChange={(e) =>
                setProfile({ ...profile, empresa: e.target.value })
              }
            />
          </div>

          <Input
            label="Dirección"
            value={profile.direccion}
            onChange={(e) =>
              setProfile({ ...profile, direccion: e.target.value })
            }
          />

          <div className="flex gap-3 pt-4">
            <button
              onClick={handleSaveProfile}
              className="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
            >
              Guardar cambios
            </button>

            <button
              onClick={handleCancelProfile}
              className="border px-4 py-2 rounded-md"
            >
              Cancelar
            </button>
          </div>
        </Section>

        {/* Seguridad */}
        <Section
          title="Seguridad"
          subtitle="Administra la seguridad de tu cuenta"
          icon={ShieldIcon}
        >
          <Input
            label="Contraseña actual"
            type="password"
            value={passwords.actual}
            onChange={(e) =>
              setPasswords({ ...passwords, actual: e.target.value })
            }
          />

          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Input
              label="Nueva contraseña"
              type="password"
              value={passwords.nueva}
              onChange={(e) =>
                setPasswords({ ...passwords, nueva: e.target.value })
              }
            />

            <Input
              label="Confirmar contraseña"
              type="password"
              value={passwords.confirmar}
              onChange={(e) =>
                setPasswords({ ...passwords, confirmar: e.target.value })
              }
            />
          </div>

          <button
            onClick={handleChangePassword}
            className="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
          >
            Cambiar contraseña
          </button>
        </Section>

        {/* Notificaciones */}
        <Section
          title="Notificaciones"
          subtitle="Configura cómo quieres recibir notificaciones"
          icon={BellIcon}
        >
          <Toggle
            label="Notificaciones por correo"
            desc="Actualizaciones sobre tus envios"
          />
          <Toggle label="Reportes semanales" desc="Resumen semanal" />
          <Toggle
            label="Notificaciones del sistema"
            desc="Mantenimiento y actualizaciones"
          />
        </Section>

        {/* Configuracion Regional */}
        <Section
          title="Configuración Regional"
          subtitle="Ajusta idioma y formato de datos"
          icon={GlobeIcon}
        >
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Select
              label="Idioma"
              value={region.idioma}
              onChange={(e) => setRegion({ ...region, idioma: e.target.value })}
              options={[
                { value: "es", label: "Español" },
                { value: "en", label: "English" },
              ]}
            />

            <Select
              label="Zona horaria"
              value={region.zonaHoraria}
              onChange={(e) =>
                setRegion({ ...region, zonaHoraria: e.target.value })
              }
              options={[{ value: "GMT-6", label: "América Central (GMT-6)" }]}
            />

            <Select
              label="Sistema de unidades"
              value={region.unidades}
              onChange={(e) =>
                setRegion({ ...region, unidades: e.target.value })
              }
              options={[
                { value: "metrico", label: "Métrico (kg, m)" },
                { value: "imperial", label: "Imperial" },
              ]}
            />

            <Select
              label="Moneda"
              value={region.moneda}
              onChange={(e) => setRegion({ ...region, moneda: e.target.value })}
              options={[
                { value: "CRC", label: "Colones (₡)" },
                { value: "USD", label: "Dólares ($)" },
              ]}
            />
          </div>
        </Section>

        {/* Zona de peligro */}
        <div className="bg-white border border-red-200 rounded-xl">
          <div className="px-6 py-4">
            <h2 className="text-red-600 font-semibold">Zona de Peligro</h2>
            <p className="text-sm text-red-500">
              Acciones irreversibles relacionadas con tu cuenta
            </p>
          </div>

          <div className="p-6">
            <div className="flex justify-between items-center bg-red-50 border border-red-200 p-4 rounded-lg">
              <div>
                <p className="font-medium text-red-900">Eliminar cuenta</p>
                <p className="text-sm text-red-700">
                  Esta acción no se puede deshacer
                </p>
              </div>

              <button
                onClick={handleDeleteAccount}
                className="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
              >
                Eliminar
              </button>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}

function Section({ title, subtitle, icon: Icon, children }) {
  return (
    <div className="bg-white rounded-xl">
      <div className="px-6 py-4">
        <div className="flex items-center gap-2">
          {Icon && (
            <span className="text-green-600">
              <Icon />
            </span>
          )}
          <h2 className="font-semibold text-lg">{title}</h2>
        </div>
        <p className="text-sm text-gray-500">{subtitle}</p>
      </div>
      <div className="p-6 space-y-4">{children}</div>
    </div>
  );
}


function Input({ label, type = "text", value, onChange }) {
  return (
    <div>
      <label className="text-sm font-medium">{label}</label>
      <input
        type={type}
        value={value}
        onChange={onChange}
        className="mt-1 w-full rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none border border-gray-400"
      />
    </div>
  );
}

function Toggle({ label, desc }) {
  return (
    <div className="flex justify-between items-center py-3">
      <div>
        <p className="font-medium">{label}</p>
        <p className="text-sm text-gray-500">{desc}</p>
      </div>
      <input type="checkbox" className="accent-green-600 w-5 h-5" />
    </div>
  );
}

function Select({ label, value, onChange, options }) {
  return (
    <div>
      <label className="text-sm font-medium">{label}</label>
      <select
        value={value}
        onChange={onChange}
        className="mt-1 w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none"
      >
        {options.map((opt) => (
          <option key={opt.value} value={opt.value}>
            {opt.label}
          </option>
        ))}
      </select>
    </div>
  );
}

