<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { invoicesApi } from '@/api/services'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()
const isCashier = computed(() => auth.user?.role === 'cashier' || !!auth.user?.owner_id)
const invoices = ref<any[]>([])
const loading = ref(true)
const search = ref('')
const deleting = ref<number | null>(null)
const confirmDelete = ref<any | null>(null)
const deleteError = ref('')

// ── Exportación ──
const showExport = ref(false)
const exportFrom = ref('')
const exportTo = ref('')
const exporting = ref<'excel' | 'zip' | null>(null)
const exportError = ref('')

onMounted(async () => {
  await load()
})

async function load() {
  loading.value = true
  try {
    const res = await invoicesApi.list()
    invoices.value = res.data.invoices
  } finally {
    loading.value = false
  }
}

const filtered = computed(() =>
  invoices.value.filter(inv => {
    const q = search.value.toLowerCase()
    return !q ||
      inv.invoice_number?.toLowerCase().includes(q) ||
      inv.recipient?.name?.toLowerCase().includes(q)
  })
)

async function doDelete(id: number) {
  deleting.value = id
  deleteError.value = ''
  try {
    await invoicesApi.delete(id)
    const inv = invoices.value.find(i => i.id === id)
    if (inv?.cae) {
      inv.status = 'annulled'
      confirmDelete.value = null
    } else {
      invoices.value = invoices.value.filter(i => i.id !== id)
      confirmDelete.value = null
    }
  } catch (e: any) {
    deleteError.value = e?.response?.data?.error || 'Error al anular la factura. Intentá de nuevo.'
  } finally {
    deleting.value = null
  }
}

function triggerBlob(blob: Blob, filename: string) {
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = filename
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  URL.revokeObjectURL(url)
}

async function doExportExcel() {
  exporting.value = 'excel'
  exportError.value = ''
  try {
    const res = await invoicesApi.exportExcel(exportFrom.value || undefined, exportTo.value || undefined)
    const suffix = exportFrom.value ? `_${exportFrom.value}_a_${exportTo.value || 'hoy'}` : ''
    triggerBlob(res.data, `facturas${suffix}.csv`)
    showExport.value = false
  } catch (e: any) {
    exportError.value = e?.response?.data?.error ?? 'Error al exportar. Intentá de nuevo.'
  } finally {
    exporting.value = null
  }
}

async function doExportZip() {
  exporting.value = 'zip'
  exportError.value = ''
  try {
    const res = await invoicesApi.exportZip(exportFrom.value || undefined, exportTo.value || undefined)
    const suffix = exportFrom.value ? `_${exportFrom.value}_a_${exportTo.value || 'hoy'}` : ''
    triggerBlob(res.data, `facturas${suffix}.zip`)
    showExport.value = false
  } catch (e: any) {
    exportError.value = e?.response?.data?.error ?? 'Error al exportar. Intentá de nuevo.'
  } finally {
    exporting.value = null
  }
}

function formatARS(n: number) {
  return new Intl.NumberFormat('es-AR', { style: 'currency', currency: 'ARS', maximumFractionDigits: 0 }).format(n)
}
function formatDate(d: string) {
  return new Date(d).toLocaleDateString('es-AR', { day: '2-digit', month: 'short', year: 'numeric' })
}
function statusBadge(s: string) {
  if (s === 'paid') return 'badge-success'
  if (s === 'pending') return 'badge-warning'
  if (s === 'annulled') return 'badge-danger'
  return 'badge-muted'
}
function statusLabel(s: string) {
  if (s === 'paid') return 'Pagada'
  if (s === 'pending') return 'Pendiente'
  if (s === 'annulled') return 'Anulada'
  return s
}
</script>

<template>
  <div>
    <div class="page-header">
      <div>
        <h1 class="page-title">{{ isCashier ? 'Caja' : 'Facturas' }}</h1>
        <p class="page-subtitle">{{ isCashier ? 'Registrá cobros y consultá las operaciones de tu caja' : 'Gestioná tus facturas electrónicas' }}</p>
      </div>
      <div class="flex gap-2">
        <button v-if="!isCashier" class="btn btn-ghost" @click="showExport = true" id="btn-export-facturas">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Exportar
        </button>
        <button class="btn btn-primary" @click="router.push('/facturas/nueva')">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          {{ isCashier ? 'Cobrar venta' : 'Nueva Factura' }}
        </button>
      </div>
    </div>

    <!-- Search -->
    <div class="search-wrap" style="max-width:340px;margin-bottom:1.25rem;">
      <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input v-model="search" class="form-input" placeholder="Buscar por número o cliente…" />
    </div>

    <div v-if="loading" style="display:flex;justify-content:center;padding:3rem;color:var(--text-muted);">
      <span class="spinner" style="width:28px;height:28px;color:var(--primary);"></span>
    </div>

    <div v-else-if="filtered.length === 0" class="empty-state">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
        <polyline points="14 2 14 8 20 8"/>
      </svg>
      <p>No se encontraron facturas</p>
      <button class="btn btn-primary btn-sm" @click="router.push('/facturas/nueva')">Crear primera factura</button>
    </div>

    <div v-else>
      <!-- Desktop Table -->
      <div class="table-wrap desktop-only">
        <table>
          <thead>
            <tr>
              <th>N° Factura</th>
              <th>Cliente</th>
              <th>Fecha</th>
              <th>ARS</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="inv in filtered" :key="inv.id">
              <td><span class="mono">{{ inv.invoice_number }}</span></td>
              <td>{{ inv.recipient?.name ?? 'Consumidor Final' }}</td>
              <td class="text-muted text-sm">{{ formatDate(inv.created_at) }}</td>
               <td class="font-semibold">{{ formatARS(inv.total_local) }}</td>
              <td><span class="badge" :class="statusBadge(inv.status)">{{ statusLabel(inv.status) }}</span></td>
              <td>
                <div class="flex gap-2">
                  <button class="btn btn-ghost btn-sm btn-icon" @click="router.push(`/facturas/${inv.id}`)" title="Ver detalle">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button v-if="!isCashier" class="btn btn-danger btn-sm btn-icon" @click="confirmDelete = inv" title="Eliminar">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="mobile-only flex flex-col gap-3">
        <div v-for="inv in filtered" :key="inv.id" class="card invoice-card-mobile" @click="router.push(`/facturas/${inv.id}`)">
          <div class="flex justify-between items-start mb-2">
            <div>
              <div class="mono text-xs">{{ inv.invoice_number }}</div>
              <div class="font-bold">{{ inv.recipient?.name ?? 'Consumidor Final' }}</div>
            </div>
            <span class="badge" :class="statusBadge(inv.status)">{{ statusLabel(inv.status) }}</span>
          </div>
          <div class="flex justify-between items-end">
            <div class="text-xs text-muted">{{ formatDate(inv.created_at) }}</div>
            <div class="text-right">
              <div class="font-bold" style="color:var(--primary); font-size:1.1rem;">{{ formatARS(inv.total_local) }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ══ MODAL EXPORTACIÓN ══ -->
    <Transition name="fade">
      <div v-if="showExport" class="modal-overlay" @click.self="showExport = false">
        <div class="modal-box" style="max-width:460px;">
          <div class="modal-header">
            <h3 class="modal-title">📊 Exportar Facturas</h3>
            <button class="btn btn-ghost btn-icon" @click="showExport = false">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>

          <p style="font-size:0.875rem;color:var(--text-muted);margin-bottom:1.25rem;">
            Filtrá por período o dejalo vacío para exportar <strong>todas</strong> las facturas.
          </p>

          <div class="flex gap-3 mb-4">
            <div class="form-group" style="flex:1;margin:0;">
              <label class="form-label">Desde</label>
              <input type="date" v-model="exportFrom" class="form-input" id="export-from" />
            </div>
            <div class="form-group" style="flex:1;margin:0;">
              <label class="form-label">Hasta</label>
              <input type="date" v-model="exportTo" class="form-input" id="export-to" />
            </div>
          </div>

          <p v-if="exportError" style="color:var(--danger);font-size:0.85rem;margin-bottom:0.75rem;padding:0.6rem;background:rgba(248,113,113,0.1);border-radius:8px;">{{ exportError }}</p>

          <div class="export-options">
            <button class="export-btn" @click="doExportExcel" :disabled="!!exporting" id="btn-export-excel">
              <span v-if="exporting === 'excel'" class="spinner" style="width:22px;height:22px;"></span>
              <template v-else>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:#22c55e"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              </template>
              <div>
                <div class="export-btn-title">Exportar Excel / CSV</div>
                <div class="export-btn-sub">Abre en Excel, LibreOffice y Google Sheets. Con columnas: fecha, número, cliente, IVA, total, CAE.</div>
              </div>
            </button>

            <button class="export-btn" @click="doExportZip" :disabled="!!exporting" id="btn-export-zip">
              <span v-if="exporting === 'zip'" class="spinner" style="width:22px;height:22px;"></span>
              <template v-else>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:#a78bfa"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
              </template>
              <div>
                <div class="export-btn-title">Descargar PDFs (ZIP)</div>
                <div class="export-btn-sub">Un PDF por factura, todo comprimido en un archivo .zip listo para el contador.</div>
              </div>
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Confirm delete modal -->
    <Transition name="fade">
      <div v-if="confirmDelete" class="modal-overlay" @click.self="confirmDelete = null">
        <div class="modal-box" style="max-width:400px;">
          <div class="modal-header">
            <h3 class="modal-title">Eliminar factura</h3>
            <button class="btn btn-ghost btn-icon" @click="confirmDelete = null">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>
          <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:0.75rem;">
            ¿Estás seguro que querés anular la factura <strong style="color:var(--text-primary);">{{ confirmDelete.invoice_number }}</strong>?
          </p>
          <p v-if="confirmDelete.cae" style="font-size:0.82rem;color:var(--text-muted);margin-bottom:1rem;padding:0.6rem 0.8rem;background:var(--surface-2,#f5f5f5);border-radius:6px;">
            ⚠️ Esta factura tiene CAE. Se emitirá una <strong>Nota de Crédito</strong> automáticamente en ARCA para anularla. El proceso puede tardar unos segundos.
          </p>
          <p v-if="deleteError" style="color:#e53e3e;font-size:0.85rem;margin-bottom:0.75rem;">{{ deleteError }}</p>
          <div class="flex gap-3" style="justify-content:flex-end;">
            <button class="btn btn-ghost" @click="confirmDelete = null; deleteError = ''">Cancelar</button>
            <button class="btn btn-danger" :disabled="!!deleting" @click="doDelete(confirmDelete.id)">
              <span v-if="deleting === confirmDelete.id" class="spinner"></span>
              <span v-else>{{ confirmDelete.cae ? 'Anular y emitir NC' : 'Eliminar' }}</span>
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.mono { font-family: 'Courier New', monospace; font-size: 0.82rem; color: var(--text-muted); }

.export-options { display: flex; flex-direction: column; gap: 0.75rem; }
.export-btn {
  display: flex; align-items: center; gap: 1rem;
  width: 100%; padding: 1rem 1.25rem; text-align: left;
  background: var(--surface-1, rgba(255,255,255,0.04));
  border: 1px solid var(--border, rgba(255,255,255,0.1));
  border-radius: 12px; cursor: pointer; color: var(--text-primary);
  transition: all 0.2s; font-family: inherit;
}
.export-btn:hover:not(:disabled) {
  border-color: var(--primary);
  background: rgba(99,102,241,0.08);
  transform: translateY(-1px);
  box-shadow: 0 4px 15px rgba(99,102,241,0.15);
}
.export-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.export-btn svg { flex-shrink: 0; }
.export-btn-title { font-weight: 600; font-size: 0.95rem; margin-bottom: 0.2rem; }
.export-btn-sub { font-size: 0.78rem; color: var(--text-muted); line-height: 1.4; }
</style>
