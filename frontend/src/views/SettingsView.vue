<script setup lang="ts">
import { ref, onMounted, reactive, computed } from 'vue'
import { settingsApi, arcaApi, posDevicesApi, mpPointApi } from '@/api/services'
import { useAuthStore } from '@/stores/auth'
import { useRoute } from 'vue-router'

const auth = useAuthStore()
const route = useRoute()
const loading = ref(true)
const saving = ref(false)
const toast = ref<{ msg: string; type: string } | null>(null)
const openSection = ref<string | null>('empresa')
const catalogEnabled = ref(true)
const todayISO = new Date().toISOString().slice(0, 10)
// Datos que exige ARCA en los comprobantes (RG 1415, Anexo II) y que FactuFlash no puede inventar.
const missingFiscalData = computed(() => {
  const missing: string[] = []
  const address = form.company_address.trim()
  if (!address || !/\d/.test(address) || address.length < 8) missing.push('Dirección fiscal completa (calle, número y localidad)')
  if (!form.iibb_number.trim() && !['exento', 'no_inscripto'].includes(form.iibb_condition)) missing.push('Número de Ingresos Brutos (o elegí "No inscripto" / "Exento" si corresponde)')
  if (!form.activity_start_date) missing.push('Fecha de inicio de actividades')
  return missing
})
const fiscalJurisdictions = [
  'Buenos Aires', 'Catamarca', 'Chaco', 'Chubut', 'Ciudad Autónoma de Buenos Aires',
  'Córdoba', 'Corrientes', 'Entre Ríos', 'Formosa', 'Jujuy', 'La Pampa', 'La Rioja',
  'Mendoza', 'Misiones', 'Neuquén', 'Río Negro', 'Salta', 'San Juan', 'San Luis',
  'Santa Cruz', 'Santa Fe', 'Santiago del Estero', 'Tierra del Fuego', 'Tucumán',
]
const fiscalJurisdictionChoice = ref('')
const fiscalJurisdictionOther = ref('')


function toggleSection(section: string) {
  openSection.value = openSection.value === section ? null : section
}

const form = reactive({
  company_name: '',
  company_cuit: '',
  company_address: '',
  company_phone: '',
  company_email: '',
  invoice_prefix: 'F',
  tax_condition: 'Responsable Inscripto',
  fiscal_jurisdiction: '',
  business_activity: '',
  iibb_number: '',
  activity_start_date: '',
  iibb_condition: '',
  default_iibb_alicuota: '' as string | number,
  dollar_rate_mode: 'manual',
  dollar_rate_manual: '1240',
  whatsapp_number: '',
  show_whatsapp_button: true,
  mp_access_token: '',
  mp_public_key: '',
  catalog_theme: 'black',
  company_logo: '',
  slug: '',
  arca_pto_vta: 1,
  bank_name: '',
  bank_cbu: '',
  bank_alias: '',
  bank_holder: '',
  pos_provider: 'none',
  pos_clover_merchant_id: '',
  pos_clover_access_token: '',
})

const logo = reactive({
  file: null as File | null,
  preview: '',
  uploading: false,
})

const arca = reactive({
  cuit: '',
  connected: false,
  certificateUploaded: false,
  csr: '',
  loading: false,
  file: null as File | null,
  certText: '',
})

const mp = reactive({
  token: '',
  configured: false,
  account: '',
  checking: false,
  error: '',
  searching: false,
  searched: false,
  terminals: [] as { id: string; integrated: boolean; added: boolean; justActivated?: boolean }[],
  busyId: '',
  name: 'Caja 1',

})

function apiError(e: any, fallback: string) {
  return e?.response?.data?.error || Object.values(e?.response?.data?.errors || {}).flat().join(' ') || fallback
}

async function checkMp() {
  mp.checking = true
  mp.error = ''
  mp.account = ''
  try {
    const { data } = await mpPointApi.check()
    mp.account = data.account
  } catch (e) {
    mp.error = apiError(e, 'No pudimos comprobar la conexión con Mercado Pago.')
  } finally {
    mp.checking = false
  }
}

async function saveMpToken() {
  const token = mp.token.trim()
  if (!token) return
  mp.checking = true
  mp.error = ''
  try {
    await settingsApi.update({ mp_access_token: token, pos_provider: 'mercadopago' })
    mp.token = ''
    mp.configured = true
    mp.terminals = []
    mp.searched = false
  } catch (e) {
    mp.error = apiError(e, 'No se pudo guardar el Access Token.')
    mp.checking = false
    return
  }
  await checkMp()
}

async function removeMpToken() {
  if (!confirm('¿Desconectar la cuenta de Mercado Pago? Los posnets dejan de recibir cobros hasta que la vuelvas a conectar.')) return
  mp.checking = true
  try {
    await settingsApi.update({ clear_mp_access_token: true, pos_provider: 'none' })
    Object.assign(mp, { configured: false, account: '', error: '', terminals: [], searched: false })
    showToast('Cuenta de Mercado Pago desconectada', 'success')
  } catch (e) {
    showToast(apiError(e, 'No se pudo desconectar la cuenta.'), 'error')
  } finally {
    mp.checking = false
  }
}

async function searchTerminals() {
  mp.searching = true
  mp.error = ''
  try {
    const { data } = await mpPointApi.terminals()
    mp.terminals = data.terminals
    mp.searched = true
  } catch (e) {
    mp.error = apiError(e, 'No pudimos buscar tus posnets en Mercado Pago.')
  } finally {
    mp.searching = false
  }
}

async function activateTerminal(t: { id: string; integrated: boolean; justActivated?: boolean }) {
  mp.busyId = t.id
  try {
    await mpPointApi.activate(t.id)
    t.integrated = true
    t.justActivated = true
  } catch (e) {
    showToast(apiError(e, 'No se pudo activar el modo integrado.'), 'error')
  } finally {
    mp.busyId = ''
  }
}

async function addTerminal(t: { id: string; added: boolean }) {
  const name = mp.name.trim()
  if (!name) { showToast('Poné un nombre para el posnet (por ejemplo: Caja 1).', 'error'); return }
  mp.busyId = t.id
  try {
    await posDevicesApi.create({ name, type: 'mercadopago_point', external_id: t.id })
    t.added = true
    await fetchPosDevices()
    showToast(`Posnet "${name}" listo para cobrar`, 'success')
  } catch (e) {
    showToast(apiError(e, 'No se pudo agregar el posnet.'), 'error')
  } finally {
    mp.busyId = ''
  }
}

const pos = reactive({
  devices: [] as any[],
  loading: false,
  newName: '',
  newType: 'mercadopago_point',
  newExternalId: '',
})

onMounted(async () => {

  if (route.query.payment === 'success') {
    showToast('Consultá Suscripción para verificar la confirmación del pago.', 'success')
  } else if (route.query.payment === 'failure') {
    showToast('El pago no pudo completarse. Reintentá nuevamente.', 'error')
  }

  try {
    const res = await settingsApi.get()
    const s = res.data.settings
    const jurisdiction = s?.fiscal_jurisdiction ?? ''
    fiscalJurisdictionChoice.value = fiscalJurisdictions.includes(jurisdiction) ? jurisdiction : (jurisdiction ? '__other__' : '')
    fiscalJurisdictionOther.value = fiscalJurisdictions.includes(jurisdiction) ? '' : jurisdiction
    if (s) Object.assign(form, {
      company_name:       s.company_name       ?? auth.user?.company_name ?? '',
      company_cuit:       s.company_cuit       ?? '',
      company_address:    s.company_address    ?? '',
      company_phone:      s.company_phone      ?? '',
      company_email:      s.company_email      ?? auth.user?.email ?? '',
      invoice_prefix:     s.invoice_prefix     ?? 'F',
      tax_condition:      s.tax_condition      ?? 'Responsable Inscripto',
      fiscal_jurisdiction: jurisdiction,
      business_activity: s.business_activity ?? '',
      iibb_number: s.iibb_number ?? '',
      activity_start_date: s.activity_start_date ? String(s.activity_start_date).slice(0, 10) : '',
      iibb_condition: s.iibb_condition ?? '',
      default_iibb_alicuota: s.default_iibb_alicuota ?? '',
      dollar_rate_mode:   s.dollar_rate_mode   ?? 'manual',
      dollar_rate_manual: s.dollar_rate_manual ?? '1240',
      whatsapp_number:    s.whatsapp_number    ?? '',
      show_whatsapp_button: s.show_whatsapp_button !== undefined ? !!s.show_whatsapp_button : true,
      mp_access_token:    s.mp_access_token    ?? '',
      mp_public_key:      s.mp_public_key      ?? '',
      catalog_theme:      s.catalog_theme === 'white' ? 'black' : (s.catalog_theme ?? 'black'),
      company_logo:       s.company_logo       ?? '',
      slug:               s.slug               ?? '',
      arca_pto_vta:       s.arca_pto_vta       ?? 1,
      bank_name:          s.bank_name          ?? '',
      bank_cbu:           s.bank_cbu           ?? '',
      bank_alias:         s.bank_alias         ?? '',
      bank_holder:        s.bank_holder        ?? '',
      pos_provider:       s.pos_provider       ?? 'none',
      pos_clover_merchant_id: s.pos_clover_merchant_id ?? '',
      pos_clover_access_token: s.pos_clover_access_token ?? '',
    })
    arca.cuit = s.arca_cuit ?? ''
    arca.connected = !!s.arca_connected
    arca.certificateUploaded = !!s.arca_certificate_uploaded
    mp.configured = !!s.mp_configured
    catalogEnabled.value = s.catalog_enabled !== false
    if (s?.company_logo) {
      let path = s.company_logo
      // Limpiar la ruta para que no se duplique /storage o /api/storage
      path = path.replace('/storage/', '').replace('public/', '').replace('/api/storage/', '')
      logo.preview = '/api/storage/' + path
    }
    await fetchPosDevices()
  } finally {
    loading.value = false
  }
  if (mp.configured && auth.user?.role !== 'cashier') checkMp()
})

async function fetchPosDevices() {
  try {
    const res = await posDevicesApi.list()
    pos.devices = res.data.devices
  } catch (e) {
    console.error('Error fetching POS devices', e)
  }
}

async function addPosDevice() {
  if (!pos.newName || !pos.newExternalId) return
  pos.loading = true
  try {
    await posDevicesApi.create({
      name: pos.newName,
      type: pos.newType,
      external_id: pos.newExternalId
    })
    pos.newName = ''
    pos.newExternalId = ''
    await fetchPosDevices()
    showToast('Dispositivo agregado', 'success')
  } catch (e: any) {
    showToast(e.response?.data?.error ?? 'Error al agregar dispositivo', 'error')
  } finally {
    pos.loading = false
  }
}

async function deletePosDevice(id: number) {
  if (!confirm('¿Eliminar este dispositivo?')) return
  try {
    await posDevicesApi.delete(id)
    await fetchPosDevices()
    showToast('Dispositivo eliminado', 'success')
  } catch {
    showToast('Error al eliminar', 'error')
  }
}

async function save() {
  const rate = form.default_iibb_alicuota
  if (rate !== '' && (!Number.isFinite(Number(rate)) || Number(rate) < 0 || Number(rate) > 100 || Math.abs(Number(rate) * 100 - Math.round(Number(rate) * 100)) > 0.000001)) {
    showToast('La alícuota de referencia debe estar entre 0 y 100, con hasta dos decimales.', 'error')
    return
  }
  saving.value = true
  try {
    const jurisdiction = fiscalJurisdictionChoice.value === '__other__' ? fiscalJurisdictionOther.value.trim() : fiscalJurisdictionChoice.value
    await settingsApi.update({ ...form, fiscal_jurisdiction: jurisdiction, default_iibb_alicuota: rate === '' ? null : Number(rate) })
    showToast('Configuración guardada', 'success')
  } catch (e: any) {
    showToast(Object.values(e?.response?.data?.errors || {}).flat().join(' ') || e?.response?.data?.message || 'Error al guardar', 'error')
  } finally {
    saving.value = false
  }
}

function showToast(msg: string, type: string) {
  toast.value = { msg, type }
  setTimeout(() => (toast.value = null), 3000)
}

async function handleLogoChange(e: Event) {
  const input = e.target as HTMLInputElement
  if (input.files && input.files[0]) {
    logo.file = input.files[0]
    logo.preview = URL.createObjectURL(input.files[0])
    
    // Subida automática al seleccionar
    logo.uploading = true
    const fd = new FormData()
    fd.append('logo', logo.file)
    try {
      const res = await settingsApi.uploadLogo(fd)
      const newPath = res.data.logo_url.replace('/api/storage/', '')
      form.company_logo = newPath
      logo.preview = '/api/storage/' + newPath
      showToast('Logo actualizado y guardado', 'success')
    } catch {
      showToast('Error al subir logo', 'error')
    } finally {
      logo.uploading = false
    }
  }
}

async function generateCsr() {
  if (!arca.cuit) return showToast('Ingresá el CUIT primero', 'error')
  arca.loading = true
  try {
    const res = await arcaApi.generateCsr(arca.cuit)
    arca.csr = res.data.csr
    downloadCsr()
  } catch (e: any) {
    showToast(e.response?.data?.error ?? 'Error al generar CSR', 'error')
  } finally {
    arca.loading = false
  }
}

function handleFile(e: Event) {
  const input = e.target as HTMLInputElement
  if (input.files) arca.file = input.files[0]
}

async function verifyArca() {
  arca.loading = true
  try { const res = await arcaApi.status(); arca.connected = res.data.connected; arca.certificateUploaded = true; showToast('Vinculación y punto de venta verificados con ARCA.', 'success') }
  catch (e: any) { arca.connected = false; showToast(e.response?.data?.error ?? 'No se pudo verificar ARCA.', 'error') }
  finally { arca.loading = false }
}

async function uploadCert() {
  if (!arca.file && !arca.certText) return
  arca.loading = true
  const fd = new FormData()
  if (arca.file) fd.append('cert', arca.file)
  if (arca.certText) fd.append('cert_text', arca.certText)
  try {
    const res = await arcaApi.uploadCert(fd)
    arca.connected = !!res.data.connected
    arca.certificateUploaded = true
    arca.file = null
    arca.certText = ''
    showToast('¡Certificado vinculado y verificado con ARCA!', 'success')
  } catch (e: any) {
    const message = e.response?.data?.error ?? 'Error al subir certificado'
    showToast(message, 'error')
  } finally {
    arca.loading = false
  }
}

async function resetArca() {
  if (!confirm('¿Restablecer la conexión con AFIP? Se borrarán las claves actuales.')) return
  arca.loading = true
  try {
    await arcaApi.reset()
    arca.connected = false
    arca.certificateUploaded = false
    arca.csr = ''
    showToast('Configuración restablecida', 'success')
  } catch {
    showToast('Error al restablecer', 'error')
  } finally {
    arca.loading = false
  }
}

function downloadCsr() {
  const blob = new Blob([arca.csr], { type: 'application/pkcs10' })
  const url = window.URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `pedido_factuflash_${arca.cuit || 'cuit'}.csr`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  window.URL.revokeObjectURL(url)
  showToast('Descargando archivo CSR', 'success')
}

import { RouterLink } from 'vue-router'

const window = (globalThis as any).window
</script>

<template>
  <div class="settings-page">
    <div class="page-header">
      <div>
        <h1 class="page-title">Configuración</h1>
        <p class="page-subtitle">Personalizá tu empresa e integraciones desde aquí</p>
      </div>
    </div>

    <div v-if="loading" style="display:flex;justify-content:center;padding:4rem;">
      <span class="spinner" style="width:32px;height:32px;color:var(--primary);"></span>
    </div>

    <form v-else @submit.prevent="save" class="accordion-wrap">

      <!-- EMPRESA SECTION -->
      <div class="acc-item" :class="{ open: openSection === 'empresa' }">
        <button type="button" class="acc-head" @click="toggleSection('empresa')">
          <span class="acc-icon" style="background:rgba(59,130,246,.12);color:#3b82f6;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          </span>
          <div class="acc-meta">
            <strong>Empresa</strong>
            <small>Razón social, CUIT, logo y dirección fiscal</small>
          </div>
          <svg class="acc-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="acc-body">
          <div class="acc-inner">
            <!-- Logo -->
            <div class="logo-row">
              <div class="logo-box">
                <img v-if="logo.preview" :src="logo.preview" />
                <span v-else>Logo</span>
              </div>
              <div>
                <p class="label-bold">Logo de la empresa</p>
                <p class="text-muted text-xs mb-2">Aparecerá en tus facturas impresas. PNG o JPG.</p>
                <div class="flex flex-col gap-2">
                  <div class="flex gap-2 items-center">
                    <label class="btn btn-sm btn-ghost" style="cursor:pointer;">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                      Seleccionar imagen
                      <input type="file" @change="handleLogoChange" accept="image/*" style="display:none;" />
                    </label>
                    <span v-if="logo.uploading" class="spinner spinner-xs"></span>
                  </div>
                </div>
              </div>
            </div>
            <!-- Campos -->
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label">Razón Social</label>
                <input v-model="form.company_name" class="form-input" placeholder="Mi Empresa S.A." />
              </div>
              <div class="form-group">
                <label class="form-label">CUIT</label>
                <input v-model="form.company_cuit" class="form-input" placeholder="20-12345678-9" />
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Dirección fiscal</label>
              <input v-model="form.company_address" class="form-input" placeholder="Av. Corrientes 1234, CABA" />
            </div>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label">Correo electrónico de contacto</label>
                <input v-model="form.company_email" class="form-input" type="email" placeholder="contacto@empresa.com" />
              </div>
              <div class="form-group">
                <label class="form-label">Teléfono</label>
                <input v-model="form.company_phone" class="form-input" placeholder="+54 11 1234-5678" />
              </div>
            </div>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label">Condición IVA</label>
                <select v-model="form.tax_condition" class="form-select">
                  <option>Responsable Inscripto</option>
                  <option>Monotributista</option>
                  <option>Exento</option>
                  <option>Consumidor Final</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="activity-start">Inicio de actividades</label>
                <input id="activity-start" v-model="form.activity_start_date" type="date" :max="todayISO" class="form-input" />
                <small class="text-muted" style="font-size:0.75rem;">Figura en tu constancia de inscripción de ARCA. Sale impresa en tus facturas.</small>
              </div>
            </div>
            <div v-if="missingFiscalData.length" class="fiscal-missing" role="status">
              <strong>A tus facturas les faltan datos que pide ARCA:</strong>
              <ul>
                <li v-for="item in missingFiscalData" :key="item">{{ item }}</li>
              </ul>
              <span>Completalos acá y tocá "Guardar Configuración". Si tenés dudas, consultá a tu contador.</span>
            </div>
            <div class="divider"></div>
            <p class="label-bold mb-3">Configuración fiscal provincial</p>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label" for="fiscal-jurisdiction">Provincia o jurisdicción principal</label>
                <select id="fiscal-jurisdiction" v-model="fiscalJurisdictionChoice" class="form-select">
                  <option value="">Seleccioná una provincia</option>
                  <option v-for="jurisdiction in fiscalJurisdictions" :key="jurisdiction" :value="jurisdiction">{{ jurisdiction }}</option>
                  <option value="__other__">Otra jurisdicción</option>
                </select>
                <input v-if="fiscalJurisdictionChoice === '__other__'" v-model="fiscalJurisdictionOther" class="form-input mt-2" maxlength="100" placeholder="Especificá la jurisdicción" />
              </div>
              <div class="form-group">
                <label class="form-label" for="business-activity">Actividad o rubro comercial</label>
                <input id="business-activity" v-model="form.business_activity" class="form-input" maxlength="150" placeholder="Ej.: Venta minorista de indumentaria" />
              </div>
              <div class="form-group">
                <label class="form-label" for="iibb-number">Número de Ingresos Brutos</label>
                <input id="iibb-number" v-model="form.iibb_number" class="form-input" maxlength="50" />
              </div>
              <div class="form-group">
                <label class="form-label" for="iibb-condition">Condición frente a Ingresos Brutos</label>
                <select id="iibb-condition" v-model="form.iibb_condition" class="form-select">
                  <option value="">Sin especificar</option>
                  <option value="local">Contribuyente local</option>
                  <option value="convenio_multilateral">Convenio Multilateral</option>
                  <option value="exento">Exento</option>
                  <option value="no_inscripto">No inscripto</option>
                  <option value="otros">Otros</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="iibb-rate">Alícuota provincial de referencia (%)</label>
                <input id="iibb-rate" v-model="form.default_iibb_alicuota" type="number" min="0" max="100" step="0.01" class="form-input" placeholder="Opcional" />
              </div>
            </div>
            <p class="text-muted" style="font-size:0.8rem;line-height:1.5;margin-top:0.75rem;">Ingresá la alícuota indicada por tu contador. Solo se usa como referencia y sugerencia al cargar un tributo; no se aplica automáticamente a las ventas. La percepción depende de la actividad, jurisdicción, régimen, padrón y operación. El IVA se configura por producto o servicio.</p>
            <!-- Datos de Transferencia Bancaria -->
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.08);">
              <p class="label-bold mb-3" style="color: var(--primary);">Datos para Transferencias Bancarias</p>
              <div class="grid-2">
                <div class="form-group">
                  <label class="form-label">Banco</label>
                  <input v-model="form.bank_name" class="form-input" placeholder="Ej: Banco Galicia" />
                </div>
                <div class="form-group">
                  <label class="form-label">Titular de la Cuenta</label>
                  <input v-model="form.bank_holder" class="form-input" placeholder="Ej: Juan Pérez" />
                </div>
              </div>
              <div class="grid-2" style="margin-top: 1rem;">
                <div class="form-group">
                  <label class="form-label">CBU / CVU</label>
                  <input v-model="form.bank_cbu" class="form-input" placeholder="00701234..." />
                </div>
                <div class="form-group">
                  <label class="form-label">Alias</label>
                  <input v-model="form.bank_alias" class="form-input" placeholder="JUAN.GALICIA.ALIAS" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ——— ENLACE RÁPIDO CATÁLOGO ————————————————————————————————— -->
      <div class="acc-item">
        <div class="acc-head" style="cursor:default;">
          <span class="acc-icon" style="background:rgba(16,185,129,.12);color:#10b981;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          </span>
          <div class="acc-meta">
            <strong>Catálogo Web</strong>
            <small>{{ catalogEnabled ? 'Personalización avanzada y ventas online' : 'Apagado: nadie puede verlo' }}</small>
          </div>
          <RouterLink to="/configuracion/catalogo" class="btn btn-xs btn-primary">Configurar Catálogo</RouterLink>
        </div>
      </div>

      <!-- ——— AFIP / ARCA ————————————————————————————————————— -->
      <div class="acc-item" :class="{ open: openSection === 'arca' }">
        <button type="button" class="acc-head" @click="toggleSection('arca')">
          <span class="acc-icon" style="background:rgba(99,102,241,.12);color:#6366f1;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </span>
          <div class="acc-meta">
            <strong>AFIP / ARCA</strong>
            <small>Certificados para facturación electrónica</small>
          </div>
          <span v-if="arca.connected" class="status-pill ok">Activo</span>
          <span v-else-if="arca.certificateUploaded" class="status-pill pending">Verificación pendiente</span>
          <span v-else class="status-pill off">Sin vincular</span>
          <svg class="acc-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="acc-body">
          <div class="acc-inner">
            <!-- Conectado -->
            <div class="flex gap-2" style="flex-wrap:wrap; margin-bottom:.75rem;">
              <button type="button" class="btn btn-sm btn-ghost" :disabled="arca.loading" @click="verifyArca">Verificar conexión y punto de venta</button>
              <RouterLink to="/soporte#guia-arca-video" class="btn btn-sm btn-primary" aria-label="Ver el tutorial en video para vincular FactuFlash con ARCA">Ver guía en video</RouterLink>
            </div>
            <div v-if="arca.connected" class="connected-box">
              <div class="check-circle">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <div class="flex-1">
                <p class="font-bold text-sm">Facturación Electrónica Activa</p>
                <p class="text-xs text-muted">Tus facturas se comunican con AFIP en tiempo real.</p>
              </div>
              <button type="button" class="btn btn-sm btn-ghost" style="color:#f87171;" @click="resetArca" :disabled="arca.loading">Desconectar</button>
            </div>

            <!-- Sin conectar -->
            <div v-else>
              <div v-if="arca.certificateUploaded" class="arca-pending-note">
                El certificado y su clave quedaron guardados. La conexión con ARCA todavía no fue verificada; la emisión de facturas seguirá pendiente hasta que el servidor pueda conectarse.
              </div>
              <section class="arca-certificate-help" aria-labelledby="arca-certificate-help-title">
                <p id="arca-certificate-help-title" class="label-bold mb-2">¿De dónde saco el certificado .crt?</p>
                <p class="text-xs text-muted mb-2">ARCA lo emite a partir del pedido CSR. Seguí estos pasos:</p>
                <ol>
                  <li>Generá el CSR desde este formulario con el CUIT del titular y descargá el archivo.</li>
                  <li>Entrá a ARCA con Clave Fiscal y abrí <strong>Administración de Certificados Digitales</strong>. Si no aparece, habilitá el servicio desde <strong>Administrador de Relaciones de Clave Fiscal</strong>.</li>
                  <li>Creá un certificado nuevo, cargá el archivo <code>.csr</code> y descargá el certificado que emite ARCA: ese archivo es el <code>.crt</code>.</li>
                  <li>En Administrador de Relaciones, autorizá el servicio <strong>Web Service de Factura Electrónica (WSFEv1)</strong> para el certificado y usá un punto de venta habilitado para Web Services.</li>
                </ol>
                <p class="text-xs text-muted mb-2"><strong>Importante:</strong> el .crt debe corresponder al CSR generado acá. La clave privada queda guardada en FactuFlash; no la compartas ni la subas a ARCA. No mezcles certificados de producción y homologación.</p>
                <a href="https://www.arca.gob.ar/ws/programadores/certificados-digitales.asp" target="_blank" rel="noopener noreferrer">Ver la guía oficial de certificados de ARCA ↗</a>
              </section>
              <div class="step-row">
                <div class="step-bubble">1</div>
                <div class="flex-1">
                  <p class="label-bold mb-1">Generá el pedido CSR</p>
                  <p class="text-xs text-muted mb-3">Ingresá tu CUIT sin guiones.</p>
                  <div class="flex gap-2">
                    <input v-model="arca.cuit" class="form-input" placeholder="20123456789" style="max-width:180px;" />
                    <button type="button" class="btn btn-sm btn-primary" :disabled="arca.loading" @click="generateCsr">Generar</button>
                  </div>
                </div>
              </div>
              <div v-if="arca.csr" class="csr-box">
                <p class="text-xs font-bold mb-2 text-muted">CSR generado — Subí este archivo en AFIP:</p>
                <button type="button" class="btn btn-sm btn-primary w-full mt-2" @click="downloadCsr">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px; display: inline-block; vertical-align: middle;">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                  </svg>
                  Descargar archivo .csr
                </button>
              </div>
              <div class="step-row mt-4">
                <div class="step-bubble">2</div>
                <div class="flex-1">
                  <p class="label-bold mb-1">Cargá el certificado (.crt)</p>
                  <p class="text-xs text-muted mb-3">Pegá el contenido o subí el archivo que te entregó AFIP.</p>
                  <textarea v-model="arca.certText" class="form-input text-xs mb-3" rows="4" placeholder="-----BEGIN CERTIFICATE-----&#10;...&#10;-----END CERTIFICATE-----"></textarea>
                  <div class="flex gap-2">
                    <input type="file" @change="handleFile" accept=".crt,.pem" class="form-input text-xs" />
                    <button type="button" class="btn btn-sm btn-primary" :disabled="(!arca.file && !arca.certText) || arca.loading" @click="uploadCert">Vincular y verificar con ARCA</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Configuración del Punto de Venta -->
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.08);">
              <div class="form-group" style="max-width:280px;">
                <label class="form-label">Punto de Venta de Facturación Electrónica</label>
                <input v-model.number="form.arca_pto_vta" type="number" min="1" class="form-input" placeholder="Ej: 2" />
                <p class="text-[10px] text-muted mt-1">El Punto de Venta registrado en AFIP para Web Services (ej. 2). No uses el de facturación manual.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── POSNET MERCADO PAGO ── -->
      <div class="acc-item" :class="{ open: openSection === 'pos' }">
        <button type="button" class="acc-head" @click="toggleSection('pos')">
          <span class="acc-icon" style="background:rgba(0,158,227,.12);color:#009ee3;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          </span>
          <div class="acc-meta">
            <strong>Posnet Mercado Pago</strong>
            <small>{{ pos.devices.length ? `${pos.devices.length} posnet${pos.devices.length > 1 ? 's' : ''} vinculado${pos.devices.length > 1 ? 's' : ''}` : 'Conectá tu Point para cobrar con tarjeta' }}</small>
          </div>
          <svg class="acc-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="acc-body">
          <div class="acc-inner">
            <p class="mp-intro">Vinculá tu posnet <strong>Mercado Pago Point</strong> en dos pasos. Lo que cobres entra directo a tu cuenta de Mercado Pago. <router-link :to="{ name: 'soporte', hash: '#guia-posnet-video' }" class="mp-video-link">Ver el video paso a paso</router-link></p>

            <!-- Paso 1 -->
            <div class="mp-step" :class="{ done: mp.configured && mp.account }">
              <div class="mp-step-head">
                <span class="mp-step-num">1</span>
                <div>
                  <strong>Conectá tu cuenta de Mercado Pago</strong>
                  <small>FactuFlash necesita el "Access Token" de tu cuenta para mandarle cobros a tu posnet.</small>
                </div>
              </div>

              <div v-if="mp.configured" class="mp-status" :class="mp.account ? 'ok' : (mp.error ? 'bad' : '')">
                <span v-if="mp.checking">Comprobando la conexión…</span>
                <span v-else-if="mp.account">Conectado con la cuenta <strong>{{ mp.account }}</strong></span>
                <span v-else-if="mp.error">{{ mp.error }}</span>
                <span v-else>Access Token guardado.</span>
                <span class="mp-status-actions">
                  <button type="button" class="btn btn-xs btn-ghost" :disabled="mp.checking" @click="checkMp">Probar conexión</button>
                  <button type="button" class="btn btn-xs btn-ghost" style="color:#f87171;" :disabled="mp.checking" @click="removeMpToken">Desconectar</button>
                </span>
              </div>

              <details class="mp-help" :open="!mp.configured">
                <summary>¿Dónde consigo el Access Token?</summary>
                <ol>
                  <li>Entrá a <a href="https://www.mercadopago.com.ar/developers/panel/app" target="_blank" rel="noopener">mercadopago.com.ar/developers</a> con la cuenta de Mercado Pago de tu negocio (la misma que usás en el posnet).</li>
                  <li>Tocá <strong>Crear aplicación</strong>, ponele un nombre (por ejemplo "FactuFlash") y en el tipo de producto elegí <strong>Mercado Pago Point</strong>. Si elegís otro, no va a poder manejar el posnet.</li>
                  <li>Dentro de la aplicación abrí <strong>Credenciales de producción</strong> y copiá el <strong>Access Token</strong> (empieza con <code>APP_USR-</code>).</li>
                  <li>Pegalo acá abajo y tocá <strong>Guardar y probar</strong>.</li>
                </ol>
                <p class="mp-warning">El Access Token es como la clave de tu cuenta: no lo compartas por mensaje ni por mail. Si alguien lo vio, renovalo desde esa misma pantalla de Mercado Pago.</p>
              </details>

              <div class="mp-token-row">
                <input v-model="mp.token" type="password" autocomplete="off" class="form-input" :placeholder="mp.configured ? 'Ya está guardado. Pegá uno nuevo solo si querés cambiarlo' : 'Pegá acá tu Access Token (APP_USR-…)'" @keyup.enter="saveMpToken" />
                <button type="button" class="btn btn-primary" :disabled="mp.checking || !mp.token.trim()" @click="saveMpToken">{{ mp.checking ? 'Probando…' : 'Guardar y probar' }}</button>
              </div>
              <p v-if="mp.error && !mp.configured" class="mp-error" role="alert">{{ mp.error }}</p>
            </div>

            <!-- Paso 2 -->
            <div class="mp-step" :class="{ disabled: !mp.configured, done: pos.devices.length > 0 }">
              <div class="mp-step-head">
                <span class="mp-step-num">2</span>
                <div>
                  <strong>Elegí tu posnet</strong>
                  <small>Prendé el Point e iniciá sesión en él con la misma cuenta de Mercado Pago. Después tocá "Buscar mis posnets".</small>
                </div>
              </div>

              <div class="mp-search-row">
                <button type="button" class="btn btn-primary" :disabled="!mp.configured || mp.searching" @click="searchTerminals">{{ mp.searching ? 'Buscando…' : (mp.searched ? 'Buscar de nuevo' : 'Buscar mis posnets') }}</button>
                <label class="mp-name">
                  <span>Nombre para el posnet</span>
                  <input v-model="mp.name" class="form-input" maxlength="60" placeholder="Ej: Caja 1" />
                </label>
              </div>

              <p v-if="mp.searched && !mp.terminals.length" class="mp-empty">No encontramos posnets en esta cuenta. Revisá que el Point esté prendido y que hayas iniciado sesión en él con la misma cuenta de Mercado Pago.</p>

              <ul v-if="mp.terminals.length" class="mp-terminals">
                <li v-for="t in mp.terminals" :key="t.id">
                  <div class="mp-terminal-info">
                    <strong>{{ t.id }}</strong>
                    <span class="mp-badge" :class="t.integrated ? 'ok' : 'warn'">{{ t.integrated ? 'Modo integrado' : 'Modo normal' }}</span>
                    <small v-if="t.justActivated" class="mp-restart">Listo. Apagá y prendé el posnet para que tome el cambio.</small>
                    <small v-else-if="!t.integrated">Para recibir cobros de FactuFlash tiene que estar en modo integrado.</small>
                  </div>
                  <span v-if="t.added" class="mp-added">Ya vinculado</span>
                  <button v-else-if="!t.integrated" type="button" class="btn btn-sm btn-ghost" :disabled="!!mp.busyId" @click="activateTerminal(t)">{{ mp.busyId === t.id ? 'Activando…' : 'Activar modo integrado' }}</button>
                  <button v-else type="button" class="btn btn-sm btn-primary" :disabled="!!mp.busyId" @click="addTerminal(t)">{{ mp.busyId === t.id ? 'Agregando…' : 'Agregar' }}</button>
                </li>
              </ul>

              <details class="mp-help">
                <summary>¿No aparece? Cargalo a mano</summary>
                <p>Si ya tenés el ID completo de la terminal (por ejemplo <code>NEWLAND_N950__…</code>), cargalo acá. Tiene que estar en modo integrado.</p>
                <div class="grid-2">
                  <input v-model="pos.newName" class="form-input" placeholder="Nombre (ej: Caja 1)" />
                  <input v-model="pos.newExternalId" class="form-input" placeholder="ID de la terminal" />
                </div>
                <button type="button" class="btn btn-sm btn-ghost mt-2" :disabled="pos.loading || !pos.newName || !pos.newExternalId" @click="addPosDevice">Agregar</button>
              </details>
            </div>

            <!-- Vinculados -->
            <div class="mp-linked">
              <p class="label-bold mb-2">Tus posnets vinculados</p>
              <div class="pos-list">
                <div v-for="d in pos.devices" :key="d.id" class="pos-device-item">
                  <div class="flex-1">
                    <strong>{{ d.name }}</strong>
                    <div class="text-[11px] text-faint">{{ d.external_id }}</div>
                  </div>
                  <button type="button" class="btn btn-xs btn-ghost" @click="deletePosDevice(d.id)" style="color:#f87171;">Quitar</button>
                </div>
                <p v-if="!pos.devices.length" class="text-xs text-muted text-center py-2">Todavía no vinculaste ningún posnet.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- PLAN SECTION -->
      <div class="acc-item" :class="{ open: openSection === 'plan' }">
        <button type="button" class="acc-head" @click="toggleSection('plan')">
          <span class="acc-icon" style="background:rgba(234,179,8,.12);color:#eab308;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          </span>
          <div class="acc-meta">
            <strong>Plan y Cuenta</strong>
            <small>Suscripción, facturación y datos de acceso</small>
          </div>
          <svg class="acc-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="acc-body">
          <div class="acc-inner">
            <div class="current-plan-banner">
              <span class="cp-label">Estado de acceso</span>
              <span class="cp-name">{{ auth.user?.has_access ? (auth.user?.plan_status === 'trial' ? 'Prueba gratuita de 7 días' : 'Período abonado vigente') : 'Acceso vencido' }}</span>
            </div>
            <p class="billing-subtitle">Consultá el vencimiento de tu acceso y elegí tu plan mensual o anual.</p>
            <RouterLink to="/suscripcion" class="btn btn-primary" style="margin:1rem 0">Ver planes y gestionar suscripción</RouterLink>
            <div class="divider"></div>

            <!-- Cuenta -->
            <p class="label-bold mb-3">Datos de la cuenta</p>
            <div class="account-row">
              <span class="text-muted text-sm">Nombre</span>
              <span class="font-bold text-sm">{{ auth.user?.name }}</span>
            </div>
            <div class="account-row">
              <span class="text-muted text-sm">Correo electrónico</span>
              <span class="font-bold text-sm">{{ auth.user?.email }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- SAVE BAR SECTION -->
      <div class="save-bar">
        <span class="text-xs text-muted hide-on-mobile">Los cambios guardan toda la configuración.</span>
        <button type="submit" class="btn btn-primary save-btn" :disabled="saving">
          <span v-if="saving" class="spinner"></span>
          <template v-else>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Guardar Configuración
          </template>
        </button>
      </div>

    </form>

    <!-- Toast -->
    <Transition name="t">
      <div v-if="toast" class="toast-float" :class="toast.type">{{ toast.msg }}</div>
    </Transition>
  </div>
</template>

<style scoped>
.settings-page { max-width: 760px; padding-bottom: 6rem; }

/* â”€â”€ ACORDEÓN â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.accordion-wrap { display: flex; flex-direction: column; gap: 0.6rem; }

.acc-item {
  border: 1px solid var(--border);
  border-radius: 14px;
  background: var(--bg-surface);
  overflow: hidden;
  transition: border-color .25s, box-shadow .25s;
}
.acc-item.open {
  border-color: rgba(99,102,241,.4);
  box-shadow: 0 4px 24px rgba(0,0,0,.12);
}

/* Header â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.acc-head {
  width: 100%; display: flex; align-items: center; gap: 1rem;
  padding: 1.1rem 1.25rem;
  background: none; border: none; cursor: pointer; text-align: left;
}
.acc-head:hover .acc-meta strong { color: var(--primary); }

.acc-icon {
  width: 40px; height: 40px; border-radius: 11px;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}

.acc-meta { flex: 1; min-width: 0; }
.acc-meta strong { display: block; font-size: 0.92rem; font-weight: 700; color: var(--text-primary); transition: color .2s; }
.acc-meta small  { display: block; font-size: 0.76rem; color: var(--text-muted); margin-top: 1px; }

.acc-chevron { color: var(--text-faint); transition: transform .3s; flex-shrink: 0; }
.open .acc-chevron { transform: rotate(180deg); color: var(--primary); }

/* Status Pills */
.status-pill { font-size: 0.65rem; font-weight: 800; padding: 3px 9px; border-radius: 20px; flex-shrink: 0; }
.status-pill.ok  { background: rgba(16,185,129,.15); color: #10b981; }
.status-pill.off { background: rgba(99,102,241,.1);  color: var(--text-muted); }

/* Body â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.acc-body {
  display: grid; grid-template-rows: 0fr;
  transition: grid-template-rows .3s cubic-bezier(.4,0,.2,1), opacity .2s;
  opacity: 0;
}
.open .acc-body { grid-template-rows: 1fr; opacity: 1; }
.acc-body > * { overflow: hidden; }

.acc-inner {
  padding: 0 1.25rem 1.5rem;
  border-top: 1px solid rgba(255,255,255,.04);
  padding-top: 1.25rem;
}

/* â”€â”€ FIELDS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.label-bold { font-size: 0.82rem; font-weight: 700; color: var(--text-primary); }

.logo-row { display: flex; align-items: center; gap: 1.5rem; padding: 1rem; background: rgba(255,255,255,.02); border-radius: 12px; margin-bottom: 1.25rem; }
.logo-box { width: 68px; height: 68px; border-radius: 10px; background: var(--bg-card); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; font-size: 0.65rem; font-weight: 700; color: var(--text-faint); }
.logo-box img { width: 100%; height: 100%; object-fit: contain; }

.info-pill {
  display: flex; align-items: center; gap: 1rem;
  background: rgba(99,102,241,.06); border: 1px solid rgba(99,102,241,.12);
  border-radius: 10px; padding: 0.85rem 1rem;
}
.catalog-code { display: block; font-family: monospace; font-size: 0.7rem; color: var(--primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.slug-input-wrap { display: flex; align-items: center; background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-md); overflow: hidden; }
.slug-prefix { padding: 0 0.75rem; background: var(--bg-muted); color: var(--text-muted); font-size: 0.8rem; border-right: 1px solid var(--border); height: 38px; display: flex; align-items: center; }
.slug-input-wrap .form-input { border: none; border-radius: 0; flex: 1; }

/* Theme dots */
.theme-pick { display: flex; gap: 0.6rem; margin-top: 0.5rem; }
.tdot { width: 26px; height: 26px; border-radius: 50%; border: 2px solid transparent; cursor: pointer; transition: .2s; }
.tdot.sel   { transform: scale(1.2); outline: 2px solid var(--primary); outline-offset: 2px; }
.tdot.white  { background:#fff; border-color:#ccc; }
.tdot.black  { background:#000; }
.tdot.blue   { background:#2563eb; }
.tdot.pink   { background:#db2777; }
.tdot.purple { background:#7c3aed; }

.toggle-row { display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; cursor: pointer; margin-top: 0.75rem; }

.divider { height: 1px; background: var(--border); margin: 1.25rem 0; }

/* Steps AFIP */
.step-row { display: flex; gap: 1rem; }
.step-bubble { width: 26px; height: 26px; border-radius: 50%; background: var(--primary); color: #fff; font-size: 0.75rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.arca-certificate-help { background: rgba(99,102,241,.07); border: 1px solid rgba(99,102,241,.18); border-radius: 12px; padding: 1rem 1.1rem; margin-bottom: 1.25rem; }
.arca-pending-note { background: rgba(245,158,11,.10); border: 1px solid rgba(245,158,11,.30); border-radius: 10px; color: var(--text-primary); font-size: .8rem; line-height: 1.5; padding: .8rem 1rem; margin-bottom: 1rem; }
.status-pill.pending { background: rgba(245,158,11,.14); color: #f59e0b; }
.arca-certificate-help ol { display: grid; gap: .45rem; margin: 0 0 .75rem; padding-left: 1.25rem; color: var(--text-muted); font-size: .78rem; line-height: 1.5; }
.arca-certificate-help strong { color: var(--text-primary); }
.arca-certificate-help a { color: var(--primary); font-size: .78rem; font-weight: 700; text-decoration: underline; text-underline-offset: 2px; }
.csr-box { background: #0d1117; border: 1px solid var(--border); border-radius: 10px; padding: 1rem; margin-top: 1rem; }
.csr-pre { font-family: monospace; font-size: 10px; color: #58a6ff; white-space: pre-wrap; word-break: break-all; max-height: 100px; overflow-y: auto; margin: 0; }

.connected-box { display: flex; align-items: center; gap: 1rem; padding: 1rem; background: rgba(16,185,129,.06); border: 1px solid rgba(16,185,129,.15); border-radius: 12px; }
.check-circle { width: 34px; height: 34px; border-radius: 50%; background: #10b981; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

/* Plans */
.current-plan-banner { background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 1rem; }
.cp-label { display: block; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--text-faint); }
.cp-name  { display: block; font-size: 1.2rem; font-weight: 900; color: #fff; margin-top: 2px; }

/* Billing Section Minimalist (Photo Style) */
.billing-container { padding: 1rem 0; }

.billing-header { margin-bottom: 2.5rem; }
.billing-badge { 
  background: rgba(99, 102, 241, 0.1); 
  color: #6366f1; 
  font-size: 10px; 
  font-weight: 800; 
  padding: 4px 12px; 
  border-radius: 6px; 
  letter-spacing: 1px;
}
.billing-title { font-size: 2.2rem; font-weight: 900; margin: 1.5rem 0 0.5rem; }
.billing-subtitle { color: var(--text-muted); font-size: 1rem; }

.active-plan-banner {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.06);
  border-radius: 20px;
  padding: 1.5rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.5rem;
}
.status-label { font-size: 11px; font-weight: 800; color: #6366f1; letter-spacing: 1px; margin-bottom: 4px; }
.status-active { color: #10b981; margin-left: 10px; background: rgba(16,185,129,0.1); padding: 2px 8px; border-radius: 4px; }
.plan-info { font-size: 0.95rem; color: #fff; }
.btn-cancel-subs {
  background: rgba(239, 68, 68, 0.05);
  border: 1px solid rgba(239, 68, 68, 0.2);
  color: #ef4444;
  font-size: 12px;
  font-weight: 700;
  padding: 8px 16px;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.2s;
}
.btn-cancel-subs:hover { background: rgba(239, 68, 68, 0.1); }
.cancel-disclaimer { font-size: 11px; font-style: italic; opacity: 0.4; margin-bottom: 3rem; padding-left: 1rem; }

.plans-grid-minimal {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
  margin-bottom: 4rem;
}

.plan-card-minimal {
  background: rgba(255, 255, 255, 0.02);
  border: 1px solid rgba(255, 255, 255, 0.06);
  border-radius: 24px;
  padding: 3rem 2rem;
  position: relative;
  display: flex;
  flex-direction: column;
  transition: all 0.3s;
}
.plan-card-minimal:hover { transform: translateY(-5px); border-color: rgba(99, 102, 241, 0.3); }
.plan-card-minimal.selected { border-color: #6366f1; background: rgba(99, 102, 241, 0.02); }
.plan-card-minimal.featured.selected { border-color: #f59e0b; background: rgba(245, 158, 11, 0.02); }

.tag {
  position: absolute;
  top: -10px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 10px;
  font-weight: 900;
  padding: 4px 16px;
  border-radius: 100px;
  white-space: nowrap;
}
.tag.popular { background: #6366f1; color: white; box-shadow: 0 0 15px rgba(99, 102, 241, 0.4); }
.tag.save { background: #f59e0b; color: white; box-shadow: 0 0 15px rgba(245, 158, 11, 0.4); }

.plan-head { margin-bottom: 2rem; text-align: center; }
.plan-icon-svg { color: var(--primary); margin-bottom: 1rem; opacity: 0.8; }
.plan-card-minimal.featured .plan-icon-svg { color: #f59e0b; }
.name { font-size: 1.5rem; font-weight: 900; margin-bottom: 0.25rem; }
.desc { font-size: 0.85rem; opacity: 0.5; }

.price { display: flex; align-items: baseline; gap: 4px; justify-content: center; margin-bottom: 2.5rem; }
.price .sym { font-size: 1.2rem; font-weight: 700; opacity: 0.4; }
.price .num { font-size: 2.8rem; font-weight: 950; color: #fff; }
.price .per { font-size: 0.9rem; opacity: 0.4; }
.plan-card-minimal.featured .num { color: #f59e0b; }

.features { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1rem; }
.features li { display: flex; align-items: center; gap: 12px; font-size: 0.9rem; font-weight: 600; opacity: 0.7; }
.check { width: 14px; height: 14px; color: #f59e0b; flex-shrink: 0; }

.selection-indicator { height: 4px; width: 80%; background: #6366f1; position: absolute; bottom: 30px; left: 10%; border-radius: 100px; opacity: 0.2; }
.selection-indicator.gold { background: #f59e0b; }
.selected .selection-indicator { opacity: 1; }

.plan-selection-bar {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.06);
  border-radius: 20px;
  padding: 1.25rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  backdrop-filter: blur(10px);
}
.selection-info .label { font-size: 10px; font-weight: 800; color: #6366f1; letter-spacing: 1px; }
.selected-plan-name { font-size: 1.2rem; font-weight: 900; margin-top: 4px; }
.selected-price { font-size: 0.85rem; font-weight: 600; opacity: 0.5; margin-left: 10px; }
.btn-pay-secure {
  background: #7c3aed;
  color: white;
  font-weight: 800;
  padding: 12px 24px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  gap: 10px;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
  transition: all 0.2s;
}
.btn-pay-secure:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4); }

@media (max-width: 640px) {
  .plans-grid-minimal { grid-template-columns: 1fr; }
  .active-plan-banner, .plan-selection-bar { flex-direction: column; gap: 1rem; text-align: center; }
}

.cancel-row { text-align: center; margin-top: 0.75rem; }
.account-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid rgba(255,255,255,.04); }

/* â”€â”€ SAVE BAR â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.save-bar {
  position: fixed; bottom: 0; left: 240px; right: 0;
  display: flex; align-items: center; justify-content: flex-end; gap: 1.5rem;
  padding: 0.9rem 2rem;
  background: rgba(15,23,42,.85); backdrop-filter: blur(12px);
  border-top: 1px solid rgba(255,255,255,.06);
  z-index: 100;
}
.save-btn {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.65rem 2rem; border-radius: 100px; font-weight: 700;
  box-shadow: 0 0 20px rgba(59,130,246,.25); transition: all .2s;
}
.save-btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 0 30px rgba(59,130,246,.45); }

/* â”€â”€ TOAST â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.toast-float {
  position: fixed; top: 1.5rem; right: 1.5rem; z-index: 9999;
  padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 600; color: #fff;
  box-shadow: 0 8px 24px rgba(0,0,0,.25);
}
.toast-float.success { background: #10b981; }
.toast-float.error   { background: #ef4444; }

.t-enter-active, .t-leave-active { transition: all .35s; }
.t-enter-from { opacity: 0; transform: translateX(40px); }
.t-leave-to   { opacity: 0; transform: translateX(40px); }

/* â”€â”€ RESPONSIVE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
@media (max-width: 900px) {
  .save-bar { left: 0; justify-content: center; }
  .hide-on-mobile { display: none; }
  .plans-row { grid-template-columns: 1fr; }
}

.pos-device-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.75rem;
  background: rgba(255,255,255,0.02);
  border: 1px solid var(--border);
  border-radius: 10px;
  margin-bottom: 0.5rem;
}
.pos-device-item strong { font-size: 0.85rem; }
.add-pos-form {
  background: var(--bg-elevated);
  padding: 1.25rem;
  border-radius: 12px;
  border: 1px dashed var(--border);
}

/* ── AGENT SECTION ────────────────────────────────────────────── */
.agent-section { margin-top: 0.5rem; }

.agent-header {
  display: flex; align-items: center; gap: 1rem;
  padding: 1rem; background: rgba(99,102,241,.06);
  border: 1px solid rgba(99,102,241,.15);
  border-radius: 12px; margin-bottom: 1.25rem;
}
.agent-icon-wrap {
  width: 40px; height: 40px; border-radius: 10px;
  background: rgba(99,102,241,.15); color: var(--primary);
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.agent-badge {
  margin-left: auto; background: var(--primary); color: #fff;
  font-size: 0.6rem; font-weight: 800; padding: 3px 9px;
  border-radius: 20px; flex-shrink: 0;
}

/* How it works */
.how-it-works {
  display: flex; align-items: center; gap: 0.5rem;
  background: var(--bg-elevated); border: 1px solid var(--border);
  border-radius: 12px; padding: 1rem; margin-bottom: 1.25rem;
  flex-wrap: wrap;
}
.hiw-step {
  display: flex; align-items: center; gap: 0.75rem; flex: 1; min-width: 120px;
}
.hiw-dot {
  width: 28px; height: 28px; border-radius: 50%;
  background: var(--primary); color: #fff;
  font-size: 0.75rem; font-weight: 800;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.hiw-text { display: flex; flex-direction: column; }
.hiw-text strong { font-size: 0.8rem; font-weight: 700; }
.hiw-text span { font-size: 0.72rem; color: var(--text-muted); }
.hiw-arrow { color: var(--text-faint); font-size: 1.2rem; flex-shrink: 0; }

/* Download card */
.download-card {
  display: flex; align-items: center; justify-content: space-between;
  gap: 1rem; padding: 1rem 1.25rem;
  background: linear-gradient(135deg, rgba(99,102,241,.08), rgba(139,92,246,.05));
  border: 1px solid rgba(99,102,241,.2); border-radius: 12px;
  margin-bottom: 1.25rem;
}
.download-left { display: flex; align-items: center; gap: 1rem; }

/* Token */
.token-section {
  background: var(--bg-elevated); border: 1px solid var(--border);
  border-radius: 10px; padding: 1rem; margin-bottom: 1.25rem;
}
.token-box {
  display: flex; align-items: center; gap: 0.5rem;
  background: #0d1117; border: 1px solid var(--border);
  border-radius: 8px; padding: 0.5rem 0.75rem;
}
.token-value {
  font-family: monospace; font-size: 0.72rem; color: #58a6ff;
  flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}

/* Install steps */
.install-steps {
  background: var(--bg-elevated); border: 1px solid var(--border);
  border-radius: 12px; padding: 1.25rem; margin-bottom: 1.25rem;
}
.install-step {
  display: flex; gap: 1rem; margin-bottom: 1.25rem;
}
.install-step:last-child { margin-bottom: 0; }
.is-num {
  width: 26px; height: 26px; border-radius: 50%;
  background: rgba(99,102,241,.15); color: var(--primary);
  font-size: 0.75rem; font-weight: 800;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  margin-top: 2px;
}
.is-body { flex: 1; min-width: 0; }
.is-title { font-size: 0.83rem; font-weight: 700; margin-bottom: 0.4rem; }

.code-block {
  background: #0d1117; border: 1px solid rgba(255,255,255,.08);
  border-radius: 8px; padding: 0.6rem 0.9rem;
  font-family: monospace; font-size: 0.78rem; color: #79c0ff;
  word-break: break-all; white-space: pre-wrap;
}

/* Network config */
.network-config {
  background: rgba(99,102,241,.06); border: 1px solid rgba(99,102,241,.1);
  border-radius: 8px; padding: 0.75rem 1rem; margin-top: 0.5rem;
}
.nc-row {
  display: flex; gap: 1rem; align-items: center;
  padding: 0.3rem 0; font-size: 0.82rem;
}
.nc-label { color: var(--text-muted); font-weight: 600; min-width: 100px; }
.nc-val { font-weight: 600; }

/* --- AGENT SECTION --- */
.agent-section {
  margin-top: 1.5rem;
  padding: 1.5rem;
  background: rgba(255, 255, 255, 0.03);
  border-radius: 20px;
  border: 1px border-white/5;
}

.agent-header {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.agent-icon-wrap {
  width: 48px;
  height: 48px;
  border-radius: 14px;
  background: rgba(99, 102, 241, 0.1);
  color: #6366f1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.agent-badge {
  margin-left: auto;
  background: #6366f1;
  color: white;
  font-size: 10px;
  font-weight: 800;
  padding: 2px 8px;
  border-radius: 100px;
  text-transform: uppercase;
}

.how-it-works {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 2rem;
  padding: 1rem;
  background: rgba(0,0,0,0.2);
  border-radius: 16px;
}

.hiw-step {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 0.5rem;
}

.hiw-dot {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: #6366f1;
  color: white;
  font-size: 12px;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
}

.hiw-text strong {
  display: block;
  font-size: 11px;
  margin-bottom: 2px;
}

.hiw-text span {
  font-size: 10px;
  opacity: 0.5;
}

.hiw-arrow {
  opacity: 0.2;
  font-weight: bold;
}

.download-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.2rem;
  background: rgba(99, 102, 241, 0.05);
  border: 1px solid rgba(99, 102, 241, 0.2);
  border-radius: 16px;
  margin-bottom: 1.5rem;
}

.download-left {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.token-section {
  margin-bottom: 1.5rem;
}

.token-box {
  display: flex;
  align-items: center;
  gap: 0.8rem;
  padding: 0.8rem 1rem;
  background: rgba(0,0,0,0.3);
  border-radius: 12px;
  border: 1px solid rgba(255,255,255,0.05);
}

.token-value {
  flex: 1;
  font-family: monospace;
  font-size: 12px;
  color: #1fede8;
  word-break: break-all;
}

.install-steps {
  border-top: 1px solid rgba(255,255,255,0.05);
  padding-top: 1.5rem;
}

.install-step {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.2rem;
}

.is-num {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  border: 1px solid rgba(255,255,255,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: bold;
  flex-shrink: 0;
  margin-top: 2px;
}

.is-title {
  font-size: 12px;
  font-weight: bold;
  margin-bottom: 0.5rem;
}

.code-block {
  background: #000;
  padding: 0.6rem 0.8rem;
  border-radius: 8px;
  font-family: monospace;
  font-size: 11px;
  color: #ddd;
  overflow-x: auto;
}

@media (max-width: 640px) {
  .how-it-works { flex-direction: column; gap: 1.5rem; }
  .hiw-arrow { display: none; }
  .download-card { flex-direction: column; gap: 1rem; text-align: center; }
  .download-left { flex-direction: column; }
}

.mp-video-link { color: #009ee3; font-weight: 700; text-decoration: underline; white-space: nowrap; }
.fiscal-missing { margin: 0.25rem 0 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(245, 158, 11, 0.12); border-left: 4px solid #f59e0b; color: #92400e; font-size: 0.85rem; line-height: 1.5; }
.fiscal-missing ul { margin: 0.35rem 0 0.35rem 1.1rem; list-style: disc; }
/* Posnet Mercado Pago */
.mp-intro { color: var(--text-muted); font-size: .9rem; margin-bottom: 1rem; line-height: 1.5; }
.mp-step { border: 1px solid var(--border); border-radius: 12px; padding: 1rem 1.1rem; margin-bottom: .9rem; background: var(--bg-surface); }
.mp-step.disabled { opacity: .55; }
.mp-step.done { border-color: rgba(16,185,129,.45); }
.mp-step-head { display: flex; gap: .8rem; align-items: flex-start; margin-bottom: .8rem; }
.mp-step-head strong { display: block; color: var(--text-primary); font-size: .95rem; }
.mp-step-head small { display: block; color: var(--text-muted); font-size: .8rem; line-height: 1.45; margin-top: .15rem; }
.mp-step-num { flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; font-size: .85rem; color: #fff; background: #009ee3; }
.mp-step.done .mp-step-num { background: #10b981; }
.mp-status { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; padding: .6rem .8rem; border-radius: 8px; font-size: .85rem; margin-bottom: .8rem; background: rgba(148,163,184,.1); color: var(--text-primary); }
.mp-status.ok { background: rgba(16,185,129,.12); }
.mp-status.bad { background: rgba(248,113,113,.12); color: #f87171; }
.mp-status-actions { display: flex; gap: .25rem; }
.mp-help { margin-bottom: .8rem; font-size: .83rem; color: var(--text-muted); }
.mp-help summary { cursor: pointer; color: #009ee3; font-weight: 600; }
.mp-help ol { margin: .6rem 0 .4rem 1.1rem; display: grid; gap: .4rem; line-height: 1.5; list-style: decimal; }
.mp-help p { margin: .5rem 0; line-height: 1.5; }
.mp-help a { color: #009ee3; text-decoration: underline; }
.mp-help code, .mp-intro code { font-size: .78rem; background: rgba(148,163,184,.15); padding: 0 .3rem; border-radius: 4px; }
.mp-warning { background: rgba(245,158,11,.12); color: #d97706; border-radius: 8px; padding: .5rem .7rem; }
.mp-token-row { display: flex; gap: .5rem; }
.mp-token-row .form-input { flex: 1; min-width: 0; }
.mp-error { color: #f87171; font-size: .82rem; margin-top: .5rem; }
.mp-search-row { display: flex; gap: .75rem; align-items: flex-end; flex-wrap: wrap; margin-bottom: .8rem; }
.mp-name { display: flex; flex-direction: column; gap: .2rem; font-size: .75rem; color: var(--text-muted); flex: 1; min-width: 160px; }
.mp-empty { font-size: .83rem; color: var(--text-muted); margin-bottom: .8rem; }
.mp-terminals { list-style: none; padding: 0; margin: 0 0 .8rem; display: grid; gap: .5rem; }
.mp-terminals li { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .7rem .8rem; border: 1px solid var(--border); border-radius: 10px; }
.mp-terminal-info { display: flex; flex-direction: column; gap: .2rem; min-width: 0; }
.mp-terminal-info strong { font-size: .82rem; color: var(--text-primary); word-break: break-all; }
.mp-terminal-info small { font-size: .75rem; color: var(--text-muted); }
.mp-terminal-info .mp-restart { color: #d97706; font-weight: 600; }
.mp-badge { align-self: flex-start; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; padding: .1rem .5rem; border-radius: 999px; }
.mp-badge.ok { background: rgba(16,185,129,.15); color: #10b981; }
.mp-badge.warn { background: rgba(245,158,11,.15); color: #d97706; }
.mp-added { font-size: .8rem; font-weight: 700; color: #10b981; white-space: nowrap; }
.mp-linked { margin-top: 1.2rem; }
@media (max-width: 640px) {
  .mp-token-row { flex-direction: column; }
  .mp-terminals li { flex-direction: column; align-items: stretch; }
}
</style>
