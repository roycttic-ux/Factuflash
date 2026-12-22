<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue'
</script>

<template>
  <div class="terms-page">
    <header class="terms-nav">
      <AppLogo :width="150" />
      <router-link to="/register" class="back-link">Volver al registro</router-link>
    </header>

    <main class="terms-card">
      <p class="eyebrow">FACTUFLASH · VERSIÓN 1.0</p>
      <h1>Términos y condiciones de uso</h1>
      <p class="intro">Leé estas condiciones antes de crear tu cuenta. Al marcar la casilla de aceptación, confirmás que las leíste y aceptás el uso de FactuFlash de acuerdo con estas reglas y con su Código de ética.</p>

      <section>
        <h2>1. Licencia de uso</h2>
        <p>FactuFlash otorga una licencia de uso temporal, no exclusiva e intransferible para utilizar el sistema durante el período de prueba o el período de suscripción abonado. El pago corresponde a esa licencia de uso y al acceso al servicio; no es la compra del sistema, del código fuente, de la marca ni de sus derechos de propiedad intelectual.</p>
      </section>

      <section>
        <h2>2. Uso legal y facturación</h2>
        <p>Está prohibido usar FactuFlash para falsificar, adulterar o emitir comprobantes con datos falsos; suplantar identidades; evadir obligaciones fiscales; acceder sin autorización; o realizar cualquier actividad ilegal, fraudulenta o que perjudique a otras personas.</p>
        <p>El titular de la cuenta debe contar con autorización para usar sus certificados y credenciales, revisar los datos antes de emitir y cumplir sus obligaciones fiscales. FactuFlash transmite las operaciones solicitadas a ARCA, pero no brinda asesoramiento contable ni determina si una operación es legal o fiscalmente correcta.</p>
      </section>

      <section>
        <h2>3. Cuenta y seguridad</h2>
        <p>El titular es responsable de la exactitud de los datos de su cuenta, de mantener protegida su contraseña y de administrar los accesos de las personas que autorice. No compartas claves privadas, contraseñas fiscales ni códigos de acceso con terceros.</p>
      </section>

      <section>
        <h2>4. Planes y pagos</h2>
        <p>El precio, la duración y la modalidad de renovación aplicables son los que se muestran antes de confirmar el pago. Cuando un plan tenga renovación automática, el cobro del período siguiente se realizará según lo informado al contratarlo.</p>
        <p>Podés cancelar la renovación desde la sección de suscripción. La cancelación evita el débito del próximo período y conserva el acceso hasta el último día del período ya abonado. Cancelar la renovación no genera, por sí solo, un reintegro proporcional por los días restantes, salvo cuando corresponda por ley, por un cobro duplicado o erróneo, o porque el servicio no haya sido prestado.</p>
      </section>

      <section>
        <h2>5. Derecho de arrepentimiento</h2>
        <p>Estas condiciones no limitan los derechos irrenunciables que correspondan a consumidores. Cuando resulte aplicable a una contratación a distancia, se mantiene el derecho de revocar la aceptación dentro de los diez (10) días corridos previstos por la normativa vigente. Ese derecho es distinto de cancelar una renovación futura.</p>
      </section>

      <section>
        <h2>6. Uso ético y medidas ante abusos</h2>
        <p>El Código de ética de FactuFlash aplica estos principios:</p>
        <ul>
          <li>usar datos y certificados autorizados y revisar la información fiscal antes de emitir;</li>
          <li>proteger contraseñas, claves privadas, tokens y datos de los comercios;</li>
          <li>usar la información solo para prestar el servicio y limitar el acceso a quien lo necesite;</li>
          <li>informar con claridad los precios, pagos, cancelaciones, interrupciones y límites del sistema;</li>
          <li>tratar a las personas con respeto y no prometer resultados o funciones que FactuFlash no garantice.</li>
        </ul>
        <p>Si existen indicios de fraude, acceso indebido o uso ilegal, FactuFlash podrá investigar y limitar temporalmente el acceso en la medida necesaria, respetando las obligaciones legales y procurando informar al titular.</p>
      </section>

      <section>
        <h2>7. Disponibilidad y cambios</h2>
        <p>El sistema puede requerir mantenimiento, actualizaciones o interrupciones por motivos técnicos o de proveedores. Se procurará comunicar los cambios relevantes y restablecer el servicio con diligencia. Las modificaciones de estas condiciones se informarán antes de que entren en vigor y no eliminarán derechos que la ley reconozca.</p>
      </section>

      <div class="terms-footer">
        <strong>Al crear la cuenta, aceptás la licencia de uso y estas reglas de utilización.</strong>
        <router-link to="/register" class="btn btn-primary">Volver y crear cuenta</router-link>
      </div>
    </main>
  </div>
</template>

<style scoped>
.terms-page { min-height: 100vh; padding: 0 1.25rem 3rem; color: var(--text-primary); }
.terms-nav { max-width: 980px; margin: 0 auto; height: 78px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(148, 163, 184, .22); }
.back-link { color: var(--text-muted); font-weight: 600; text-decoration: none; }
.back-link:hover { color: var(--primary); }
.terms-card { max-width: 860px; margin: 2rem auto 0; padding: clamp(1.4rem, 4vw, 3rem); border: 1px solid rgba(148, 163, 184, .22); border-radius: 22px; background: rgba(255,255,255,.96); box-shadow: 0 18px 55px rgba(15, 23, 42, .12); }
.eyebrow { margin: 0 0 .65rem; color: var(--primary); font-size: .75rem; font-weight: 800; letter-spacing: .12em; }
h1 { margin: 0; font-size: clamp(1.8rem, 5vw, 2.5rem); line-height: 1.15; }
.intro { margin: 1rem 0 2rem; color: var(--text-muted); line-height: 1.65; }
section { padding: 1.25rem 0; border-top: 1px solid rgba(148, 163, 184, .2); }
h2 { margin: 0 0 .55rem; font-size: 1.08rem; }
section p { margin: .5rem 0 0; line-height: 1.65; }
.terms-footer { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1.25rem; padding-top: 1.5rem; border-top: 1px solid rgba(148, 163, 184, .2); }
.terms-footer strong { max-width: 500px; line-height: 1.5; }
@media (max-width: 600px) { .terms-page { padding-inline: .75rem; } .terms-footer { align-items: stretch; flex-direction: column; } .terms-footer .btn { justify-content: center; } }
</style>
