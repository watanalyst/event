<template>
  <div class="min-h-screen text-gray-900">
    <div class="max-w-6xl mx-auto p-6">
      <header class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-4xl font-bold text-white drop-shadow-md relative inline-block pb-2">
            Evento Integra Agro 2026
            <span class="absolute left-0 -bottom-1 h-1 w-16 rounded-full bg-green-600"></span>
          </h1>
        </div>

        <div class="flex items-center justify-end">
          <div
            class="flex items-center gap-2 rounded-full bg-white/70 backdrop-blur-md px-4 py-2 shadow-sm text-sm text-gray-800"
          >
            <span class="text-base">🕒</span>
            <span class="font-medium">{{ nowFormatted }}</span>
          </div>
        </div>
      </header>

      <!-- Tabs -->
      <div class="mt-4 border-b border-white/30">
        <nav class="-mb-px flex gap-8" aria-label="Tabs">
          <button
            type="button"
            class="py-3 text-sm font-semibold border-b-2 transition"
            :class="activeTab === 'checkin'
              ? 'border-green-600 text-white'
              : 'border-transparent text-white/70 hover:text-white hover:border-white/50'"
            @click="activeTab = 'checkin'"
          >
            Check-in (Cadastro)
          </button>

          <button
            type="button"
            class="py-3 text-sm font-semibold border-b-2 transition"
            :class="activeTab === 'list'
              ? 'border-green-600 text-white'
              : 'border-transparent text-white/70 hover:text-white hover:border-white/50'"
            @click="openListTab()"
          >
            Presença (Lista)
          </button>
        </nav>
      </div>

      <!-- Tab: Check-in -->
      <section v-if="activeTab === 'checkin'" class="mt-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
          <div class="lg:col-span-2">
            <div class="rounded-2xl border border-white/30 bg-white/75 backdrop-blur-lg shadow-xl p-4">
              <div class="p-4 border-b">
                <h2 class="text-lg font-semibold">Cadastrar visitante</h2>
                <p class="mt-1 text-sm text-gray-600">
                  Preencha os dados e salve. Em seguida, você pode imprimir a etiqueta.
                </p>
              </div>

              <form class="p-4 space-y-4" @submit.prevent="submitCheckin">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                  <!-- Perfil -->
                  <div class="md:col-span-2 relative" data-dd="profile">
                    <label class="block text-sm font-medium">Perfil</label>

                    <input
                      v-model="form.participant_profile"
                      type="text"
                      class="mt-1 w-full rounded-lg border px-3 py-2 outline-none focus:ring-2 focus:ring-gray-200"
                      placeholder="SELECIONE OU DIGITE"
                      autocomplete="off"
                      @focus="openProfileDropdown()"
                      @input="onProfileInput"
                      @keydown.down.prevent="profileMove(1)"
                      @keydown.up.prevent="profileMove(-1)"
                      @keydown.enter.prevent="profileSelectActive()"
                      @keydown.esc.prevent="closeProfileDropdown()"
                    />

                    <div
                      v-if="profileDropdownOpen && profileSuggestions.length > 0"
                      class="absolute z-20 mt-1 w-full rounded-lg border bg-white shadow-lg overflow-hidden max-h-64 overflow-y-auto"
                    >
                      <button
                        v-for="(p, idx) in profileSuggestions"
                        :key="p"
                        type="button"
                        class="w-full text-left px-3 py-2 text-sm"
                        :class="idx === profileActiveIndex ? 'bg-gray-100' : 'hover:bg-gray-50'"
                        @mousedown.prevent="selectProfile(p)"
                      >
                        {{ p }}
                      </button>
                    </div>

                    <p v-if="errors.participant_profile" class="mt-1 text-sm text-red-600">
                      {{ errors.participant_profile }}
                    </p>
                  </div>

                  <div class="md:col-span-2">
                    <label class="block text-sm font-medium">Nome</label>
                    <input
                      v-model="form.name"
                      type="text"
                      class="mt-1 w-full rounded-lg border px-3 py-2 outline-none focus:ring-2 focus:ring-gray-200"
                      placeholder="NOME COMPLETO"
                      autocomplete="off"
                      @input="onNameInput"
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                  </div>

                  <div>
                    <label class="block text-sm font-medium">CPF</label>
                    <input
                      v-model="form.cpf"
                      type="text"
                      inputmode="numeric"
                      class="mt-1 w-full rounded-lg border px-3 py-2 outline-none focus:ring-2 focus:ring-gray-200"
                      placeholder="000.000.000-00"
                      autocomplete="off"
                      maxlength="14"
                      @input="onCpfInput"
                      @blur="validateCpfField"
                    />
                    <p v-if="errors.cpf" class="mt-1 text-sm text-red-600">{{ errors.cpf }}</p>
                  </div>

                  <div>
                    <label class="block text-sm font-medium">Telefone</label>
                    <input
                      v-model="form.phone"
                      type="text"
                      inputmode="numeric"
                      class="mt-1 w-full rounded-lg border px-3 py-2 outline-none focus:ring-2 focus:ring-gray-200"
                      placeholder="(00) 00000-0000"
                      autocomplete="off"
                      maxlength="15"
                      @input="onPhoneInput"
                      @blur="validatePhoneField"
                    />
                    <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
                  </div>

                  <!-- Cidade/UF -->
                  <div class="md:col-span-2 relative" data-dd="city">
                    <label class="block text-sm font-medium">Cidade / UF</label>

                    <input
                      v-model="form.city_search"
                      type="text"
                      class="mt-1 w-full rounded-lg border px-3 py-2 outline-none focus:ring-2 focus:ring-gray-200"
                      placeholder="DIGITE A CIDADE (EX: LONDRINA - PR)"
                      autocomplete="off"
                      @input="onCityInput"
                      @blur="onCityBlur"
                      @keydown.down.prevent="cityMove(1)"
                      @keydown.up.prevent="cityMove(-1)"
                      @keydown.enter.prevent="citySelectActive()"
                      @keydown.esc.prevent="closeCityDropdown()"
                    />

                    <div v-if="isCityLoading" class="mt-1 text-xs text-gray-500">Buscando...</div>

                    <div
                      v-if="cityDropdownOpen && citySuggestions.length > 0"
                      class="absolute z-20 mt-1 w-full rounded-lg border bg-white shadow-lg overflow-hidden"
                    >
                      <button
                        v-for="(opt, idx) in citySuggestions"
                        :key="opt.ibge_code"
                        type="button"
                        class="w-full text-left px-3 py-2 text-sm"
                        :class="idx === cityActiveIndex ? 'bg-gray-100' : 'hover:bg-gray-50'"
                        @mousedown.prevent="selectCity(opt)"
                      >
                        {{ opt.label }}
                        <span class="text-xs text-gray-500">({{ opt.ibge_code }})</span>
                      </button>
                    </div>

                    <p v-if="errors.city_name" class="mt-1 text-sm text-red-600">
                      {{ errors.city_name }}
                    </p>
                  </div>

                  <!-- Técnico Responsável -->
                  <div class="md:col-span-2 relative" data-dd="tech">
                    <label class="block text-sm font-medium">Técnico Responsável</label>

                    <input
                      v-model="form.responsible_tech"
                      type="text"
                      class="mt-1 w-full rounded-lg border px-3 py-2 outline-none focus:ring-2 focus:ring-gray-200
                             bg-transparent focus:bg-white
                             disabled:bg-transparent disabled:text-gray-600 disabled:cursor-not-allowed disabled:opacity-100"
                      placeholder="SELECIONE OU DIGITE"
                      autocomplete="off"
                      :disabled="!isFuncionario"
                      @focus="isFuncionario && openTechDropdown()"
                      @input="isFuncionario && onTechInput()"
                      @keydown.down.prevent="isFuncionario && techMove(1)"
                      @keydown.up.prevent="isFuncionario && techMove(-1)"
                      @keydown.enter.prevent="isFuncionario && techSelectActive()"
                      @keydown.esc.prevent="isFuncionario && closeTechDropdown()"
                    />


                    <div
                      v-if="isFuncionario && techDropdownOpen && techSuggestions.length > 0"
                      class="absolute z-20 mt-1 w-full rounded-lg border bg-white shadow-lg overflow-hidden max-h-64 overflow-y-auto"
                    >
                      <button
                        v-for="(t, idx) in techSuggestions"
                        :key="t"
                        type="button"
                        class="w-full text-left px-3 py-2 text-sm"
                        :class="idx === techActiveIndex ? 'bg-gray-100' : 'hover:bg-gray-50'"
                        @mousedown.prevent="selectTech(t)"
                      >
                        {{ t }}
                      </button>
                    </div>

                    <p v-if="errors.responsible_tech" class="mt-1 text-sm text-red-600">
                      {{ errors.responsible_tech }}
                    </p>
                  </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                  <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-medium hover:bg-gray-800 disabled:opacity-50"
                    :disabled="isSubmitting"
                  >
                    {{ isSubmitting ? 'Salvando...' : 'Salvar' }}
                  </button>

                  <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg border px-4 py-2 text-sm font-medium hover:bg-gray-50"
                    @click="resetForm"
                    :disabled="isSubmitting"
                  >
                    Limpar
                  </button>

                  <div v-if="flash.success" class="text-sm text-green-700">{{ flash.success }}</div>
                  <div v-if="flash.error" class="text-sm text-red-700">{{ flash.error }}</div>
                </div>
              </form>
            </div>
          </div>

          <!-- Side info -->
          <div class="lg:col-span-1">
            <div class="rounded-2xl border border-white/30 bg-white/75 backdrop-blur-lg shadow-xl p-4">
              <h3 class="text-sm font-semibold">Dicas rápidas</h3>
              <ul class="mt-3 text-sm text-gray-600 space-y-2 list-disc pl-5">
                <li>CPF é único: não permite duplicidade.</li>
                <li>Após salvar, você escolhe imprimir etiqueta.</li>
                <li>Reimpressão fica na guia “Presença”.</li>
              </ul>

              <div v-if="lastCreated" class="mt-5 rounded-xl border bg-gray-50 p-4">
                <div class="text-xs text-gray-500">Último cadastrado</div>
                <div class="text-sm text-gray-700">{{ lastCreated.participant_profile || '-' }}</div>
                <div class="mt-1 font-semibold">{{ lastCreated.name }}</div>
                <div class="text-sm text-gray-700">
                  {{ lastCreated.city_name ? `${lastCreated.city_name} - ${lastCreated.state_uf}` : '-' }}
                </div>
                <div class="text-xs text-gray-500 mt-1">{{ formatDateTime(lastCreated.created_at) }}</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Tab: List -->
      <section v-else class="mt-4">
        <div class="rounded-2xl border border-white/30 bg-white/75 backdrop-blur-lg shadow-xl">
          <div class="p-4 border-b flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
              <h2 class="text-lg font-semibold">Presença (cadastrados)</h2>
              <p class="mt-1 text-sm text-gray-600">Busque por nome, CPF, cidade ou UF e reimprima a etiqueta.</p>
            </div>

            <div class="flex items-center gap-2">
              <input
                v-model.trim="listQuery"
                type="text"
                class="w-full md:w-80 rounded-lg border px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-gray-200"
                placeholder="Digite perfil, nome, CPF, cidade ou UF…"
                @keyup.enter="onSearchClick()"
              />
              <button
                type="button"
                class="rounded-lg bg-gray-900 px-3 py-2 text-white text-sm font-medium hover:bg-gray-800 disabled:opacity-50"
                @click="onSearchClick()"
                :disabled="isLoadingList"
                title="Buscar"
              >
                Buscar
              </button>

              <button
                type="button"
                class="rounded-lg border px-3 py-2 text-sm font-medium hover:bg-gray-50 disabled:opacity-50"
                @click="reloadAllAttendees()"
                :disabled="isLoadingList"
                title="Recarregar lista"
              >
                Recarregar
              </button>
            </div>
          </div>

          <div class="p-4 overflow-x-auto">
            <table class="min-w-full text-sm">
              <thead class="text-left text-gray-600">
                <tr class="border-b">
                  <th class="py-3 px-1 font-semibold">Perfil</th>
                  <th class="py-3 px-1 font-semibold">Nome</th>
                  <th class="py-3 px-1 font-semibold">CPF</th>
                  <th class="py-3 px-1 font-semibold">Telefone</th>
                  <th class="py-3 px-1 font-semibold">Cidade / UF</th>
                  <th class="py-3 px-1 font-semibold">Check-in</th>
                  <th class="py-3 px-1 font-semibold">Etiqueta</th>
                  <th class="py-3 px-1 font-semibold text-right">Ações</th>
                </tr>
              </thead>

              <tbody>
                <tr v-if="isLoadingList" class="border-b">
                  <td class="py-4" colspan="8">Carregando lista completa...</td>
                </tr>

                <tr v-else-if="attendeesPage.length === 0" class="border-b">
                  <td class="py-4" colspan="8">Nenhum registro encontrado.</td>
                </tr>

                <tr v-else v-for="a in attendeesPage" :key="a.id" class="border-b hover:bg-gray-50">
                  <td class="py-3 px-1 font-medium text-gray-900">{{ a.participant_profile }}</td>
                  <td class="py-3 px-1 font-medium text-gray-900">{{ a.name }}</td>
                  <td class="py-3 px-1 text-gray-800">{{ formatCpf(a.cpf) }}</td>
                  <td class="py-3 px-1 text-gray-800">{{ formatPhone(a.phone) }}</td>
                  <td class="py-3 px-1 text-gray-800">
                    {{ a.city_name ? `${a.city_name} - ${a.state_uf}` : '-' }}
                  </td>
                  <td class="py-3 px-1 text-gray-600">{{ formatDateTime(a.created_at) }}</td>
                  <td class="py-3 px-1">
                    <span
                      class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium border"
                      :class="a.label_printed
                        ? 'bg-green-200 text-green-900 border-green-300'
                        : 'bg-red-100 text-red-800 border-red-200'"
                    >
                      {{ a.label_printed ? 'Sim' : 'Não' }}
                    </span>
                  </td>

                  <td class="py-3 px-1 text-right">
                    <button
                      type="button"
                      class="inline-flex items-center justify-center rounded-lg border px-3 py-2 text-sm font-medium hover:bg-gray-50"
                      @click="openPrintModal(a)"
                      title="Reimprimir etiqueta"
                    >
                      🖨️
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>

            <div v-if="!isLoadingList && totalFiltered > 0" class="mt-4 flex items-center justify-between text-sm text-gray-600">
              <div>
                {{ rangeFrom }}–{{ rangeTo }} de {{ totalFiltered }}
              </div>

              <div class="flex items-center gap-2">
                <button
                  class="rounded-lg border px-3 py-2 hover:bg-gray-50 disabled:opacity-50"
                  :disabled="localPage <= 1"
                  @click="prevLocal()"
                >
                  Anterior
                </button>

                <button
                  class="rounded-lg border px-3 py-2 hover:bg-gray-50 disabled:opacity-50"
                  :disabled="localPage >= totalPages"
                  @click="nextLocal()"
                >
                  Próxima
                </button>
              </div>
            </div>

            <div v-if="loadError" class="mt-3 text-sm text-red-700">
              {{ loadError }}
            </div>
          </div>
        </div>
      </section>

      <!-- Print Modal -->
      <div v-if="printModal.open" class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-black/40" @click="closePrintModal"></div>

        <div class="absolute inset-0 flex items-center justify-center p-4">
          <div class="w-full max-w-md rounded-2xl bg-white shadow-xl border">
            <div class="p-5 border-b">
              <div class="flex items-start gap-3">
                <img :src="logoSrc" alt="BTZ" class="h-10 w-10 object-contain mt-0.5" />

                <div class="flex-1">
                  <h3 class="text-lg font-semibold">Imprimir etiqueta?</h3>
                  <p class="mt-1 text-sm text-gray-600">
                    Se imprimir, será marcado como impresso.
                  </p>
                </div>
              </div>
            </div>

            <div class="p-4">
              <div class="rounded-lg border bg-gray-50 p-4">
                <div class="text-xs text-gray-500">Prévia da etiqueta</div>

                <div class="mt-2 font-[Arial] uppercase font-bold leading-[1.05] text-[12px] whitespace-nowrap overflow-hidden text-ellipsis text-gray-700">
                  {{ printLabelProfile(printModal.attendee) }}
                </div>

                <div class="mt-[2px] font-[Arial] font-extrabold leading-[1.05] text-[18px] whitespace-nowrap overflow-hidden text-ellipsis text-gray-900">
                  {{ printLabelName(printModal.attendee) }}
                </div>

                <div class="mt-[4px] font-[Arial] font-bold leading-[1.05] text-[14px] whitespace-nowrap overflow-hidden text-ellipsis text-gray-800">
                  {{ printLabelCity(printModal.attendee) }}
                </div>
              </div>

              <div class="mt-5 flex items-center justify-end gap-2">
                <button
                  type="button"
                  class="rounded-lg border px-4 py-2 text-sm font-medium hover:bg-gray-50"
                  @click="closePrintModal"
                  :disabled="printModal.loading"
                >
                  Cancelar
                </button>

                <button
                  type="button"
                  class="rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-medium hover:bg-gray-800 disabled:opacity-50"
                  @click="confirmPrint"
                  :disabled="printModal.loading"
                >
                  {{ printModal.loading ? 'Processando...' : 'Imprimir' }}
                </button>
              </div>

              <div v-if="printModal.error" class="mt-3 text-sm text-red-600">
                {{ printModal.error }}
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, reactive, computed, onMounted, onBeforeUnmount, watch } from 'vue'

/** Logo em public/img => URL absoluta */
const logoSrc = '/img/logo_btz.png'

/** Participant Profile options */
const PARTICIPANT_PROFILES = [
  'EQUIPE DE STANDS / EXPOSITORES',
  'FUNCIONÁRIO GRUPO BTZ',
  'INTEGRADO (GRANJEIRO)',
  'VISITANTE / CONVIDADO',
]

// Regras Perfil x Técnico
const PROFILE_FUNCIONARIO = 'FUNCIONÁRIO GRUPO BTZ'
const TECH_NAO_SE_APLICA = 'NÃO SE APLICA'

/** ====== CLOCK ====== */
const now = ref(new Date())
let clockTimer = null

const nowFormatted = computed(() => {
  return now.value.toLocaleString('pt-BR', { dateStyle: 'short', timeStyle: 'medium' })
})

onMounted(() => {
  clockTimer = setInterval(() => (now.value = new Date()), 1000)
})

onBeforeUnmount(() => {
  if (clockTimer) clearInterval(clockTimer)
})

/** ====== STATE ====== */
const activeTab = ref('checkin')
const isSubmitting = ref(false)
const isLoadingList = ref(false)
const loadError = ref('')

/** ====== FORM ====== */
const form = reactive({
  participant_profile: '',
  name: '',
  cpf: '',
  phone: '',
  city_search: '',
  city_name: '',
  state_uf: '',
  city_ibge_code: null,
  responsible_tech: '',
})

const citySelectedLabel = ref('')

const isFuncionario = computed(() => {
  return upper(form.participant_profile).trim() === PROFILE_FUNCIONARIO
})

/** ====== ERRORS ====== */
const errors = reactive({
  participant_profile: '',
  name: '',
  cpf: '',
  phone: '',
  city_name: '',
  responsible_tech: '',
})

const flash = reactive({ success: '', error: '' })
const lastCreated = ref(null)

/** ====== LIST (CLIENT-SIDE FILTER) ====== */
const listQuery = ref('')
const attendeesRaw = ref([]) // lista completa carregada do backend
const localPage = ref(1)
const pageSize = ref(10)

function digitsOnly(v) {
  return (v || '').toString().replace(/\D+/g, '')
}

function upper(v) {
  return (v ?? '').toString().toUpperCase()
}

function normStr(v) {
  return (v ?? '')
    .toString()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '') // remove acentos
    .toUpperCase()
    .trim()
}

const attendeesFiltered = computed(() => {
  const q = normStr(listQuery.value)
  const qDigits = digitsOnly(listQuery.value)

  if (!q && !qDigits) return attendeesRaw.value

  return attendeesRaw.value.filter((a) => {
    const perfil = normStr(a.participant_profile)
    const nome = normStr(a.name)
    const cpf = digitsOnly(a.cpf)
    const tel = digitsOnly(a.phone)
    const cidade = normStr(a.city_name)
    const uf = normStr(a.state_uf)

    const cidadeUf1 = `${cidade} - ${uf}`
    const cidadeUf2 = `${cidade}-${uf}`
    const cidadeUf3 = `${cidade} ${uf}`

    const matchText =
      perfil.includes(q) ||
      nome.includes(q) ||
      cidade.includes(q) ||
      uf.includes(q) ||
      cidadeUf1.includes(q) ||
      cidadeUf2.includes(q) ||
      cidadeUf3.includes(q)

    const matchDigits =
      qDigits && (cpf.includes(qDigits) || tel.includes(qDigits))

    return matchText || matchDigits
  })
})

const totalFiltered = computed(() => attendeesFiltered.value.length)

const totalPages = computed(() => {
  return Math.max(1, Math.ceil(totalFiltered.value / pageSize.value))
})

const attendeesPage = computed(() => {
  const start = (localPage.value - 1) * pageSize.value
  return attendeesFiltered.value.slice(start, start + pageSize.value)
})

const rangeFrom = computed(() => {
  if (totalFiltered.value === 0) return 0
  return (localPage.value - 1) * pageSize.value + 1
})

const rangeTo = computed(() => {
  return Math.min(localPage.value * pageSize.value, totalFiltered.value)
})

watch(listQuery, () => {
  localPage.value = 1
})

function prevLocal() {
  localPage.value = Math.max(1, localPage.value - 1)
}
function nextLocal() {
  localPage.value = Math.min(totalPages.value, localPage.value + 1)
}

/** ====== PRINT MODAL ====== */
const printModal = reactive({
  open: false,
  loading: false,
  attendee: null,
  error: '',
})

/** ====== HELPERS ====== */
function resetErrors() {
  errors.participant_profile = ''
  errors.name = ''
  errors.cpf = ''
  errors.phone = ''
  errors.city_name = ''
  errors.responsible_tech = ''
  flash.success = ''
  flash.error = ''
}

function resetForm() {
  form.participant_profile = ''
  form.name = ''
  form.cpf = ''
  form.phone = ''
  form.city_search = ''
  form.city_name = ''
  form.state_uf = ''
  form.city_ibge_code = null
  form.responsible_tech = ''
  citySelectedLabel.value = ''
  resetErrors()
}

/** CPF mask ###.###.###-## */
function maskCpf(value) {
  const d = digitsOnly(value).slice(0, 11)
  const p1 = d.slice(0, 3)
  const p2 = d.slice(3, 6)
  const p3 = d.slice(6, 9)
  const p4 = d.slice(9, 11)

  let out = p1
  if (p2) out += `.${p2}`
  if (p3) out += `.${p3}`
  if (p4) out += `-${p4}`
  return out
}
function formatCpf(cpf) {
  const d = digitsOnly(cpf).padStart(11, '0').slice(-11)
  return `${d.slice(0,3)}.${d.slice(3,6)}.${d.slice(6,9)}-${d.slice(9,11)}`
}

/** Phone mask (##) ####-#### or (##) #####-#### */
function maskPhone(value) {
  const d = digitsOnly(value).slice(0, 11)
  const ddd = d.slice(0, 2)
  const rest = d.slice(2)
  if (!ddd) return ''

  if (rest.length <= 8) {
    const p1 = rest.slice(0, 4)
    const p2 = rest.slice(4, 8)
    let out = `(${ddd})`
    if (p1) out += ` ${p1}`
    if (p2) out += `-${p2}`
    return out
  }

  const p1 = rest.slice(0, 5)
  const p2 = rest.slice(5, 9)
  let out = `(${ddd})`
  if (p1) out += ` ${p1}`
  if (p2) out += `-${p2}`
  return out
}
function formatPhone(phone) {
  return maskPhone(phone)
}

/** CPF validation (DV) */
function isValidCpf(raw) {
  const cpf = digitsOnly(raw)
  if (cpf.length !== 11) return false
  if (/^(\d)\1{10}$/.test(cpf)) return false

  const calcDv = (base) => {
    let sum = 0
    for (let i = 0; i < base.length; i++) sum += Number(base[i]) * (base.length + 1 - i)
    const mod = sum % 11
    return mod < 2 ? 0 : 11 - mod
  }

  const dv1 = calcDv(cpf.slice(0, 9))
  const dv2 = calcDv(cpf.slice(0, 9) + dv1)
  return cpf === cpf.slice(0, 9) + String(dv1) + String(dv2)
}
function isValidPhone(raw) {
  const d = digitsOnly(raw)
  return d.length === 10 || d.length === 11
}

function formatDateTime(iso) {
  if (!iso) return '-'
  try { return new Date(iso).toLocaleString('pt-BR') } catch { return iso }
}

/** ====== INPUT HANDLERS ====== */
function sanitizeNameCore(value) {
  return upper(value).replace(/[^A-ZÀ-ÖØ-öø-ÿ '\-]/g, '')
}
function onNameInput() {
  form.name = sanitizeNameCore(form.name)
}
function onCpfInput() {
  form.cpf = maskCpf(form.cpf)
  if (errors.cpf) errors.cpf = ''
}
function onPhoneInput() {
  form.phone = maskPhone(form.phone)
  if (errors.phone) errors.phone = ''
}

function validateCpfField() {
  const d = digitsOnly(form.cpf)
  if (!d) return (errors.cpf = 'CPF é obrigatório.'), false
  if (d.length !== 11) return (errors.cpf = 'CPF deve ter 11 dígitos.'), false
  if (!isValidCpf(d)) return (errors.cpf = 'CPF inválido.'), false
  errors.cpf = ''
  return true
}
function validatePhoneField() {
  const d = digitsOnly(form.phone)
  if (!d) return (errors.phone = 'Telefone é obrigatório.'), false
  if (!isValidPhone(d)) return (errors.phone = 'Telefone inválido (use 10 ou 11 dígitos com DDD).'), false
  errors.phone = ''
  return true
}

/** ====== CLICK OUTSIDE ====== */
function onGlobalClick(e) {
  if (!e?.target?.closest?.('[data-dd="city"]')) closeCityDropdown()
  if (!e?.target?.closest?.('[data-dd="tech"]')) closeTechDropdown()
  if (!e?.target?.closest?.('[data-dd="profile"]')) closeProfileDropdown()
}
onMounted(() => window.addEventListener('click', onGlobalClick))
onBeforeUnmount(() => window.removeEventListener('click', onGlobalClick))

/** ====== PROFILE AUTOCOMPLETE ====== */
const profileDropdownOpen = ref(false)
const profileSuggestions = ref([])
const profileActiveIndex = ref(0)

function openProfileDropdown() {
  profileDropdownOpen.value = true
  onProfileInput()
}
function closeProfileDropdown() {
  profileDropdownOpen.value = false
  profileActiveIndex.value = 0
}
function onProfileInput() {
  form.participant_profile = upper(form.participant_profile)
  const q = (form.participant_profile || '').trim().toUpperCase()

  profileSuggestions.value = q
    ? PARTICIPANT_PROFILES.filter(p => p.toUpperCase().includes(q))
    : [...PARTICIPANT_PROFILES]

  profileActiveIndex.value = 0
  profileDropdownOpen.value = profileSuggestions.value.length > 0

  if (errors.participant_profile) errors.participant_profile = ''
}
function profileMove(dir) {
  if (!profileDropdownOpen.value || profileSuggestions.value.length === 0) return
  const max = profileSuggestions.value.length - 1
  profileActiveIndex.value = Math.min(max, Math.max(0, profileActiveIndex.value + dir))
}
function profileSelectActive() {
  if (!profileDropdownOpen.value || profileSuggestions.value.length === 0) return
  selectProfile(profileSuggestions.value[profileActiveIndex.value])
}
function selectProfile(p) {
  form.participant_profile = p
  closeProfileDropdown()
}

// Regra automática: Perfil != FUNCIONÁRIO GRUPO BTZ => Técnico = "NÃO SE APLICA" (travado)
watch(
  () => form.participant_profile,
  () => {
    const perfil = upper(form.participant_profile).trim()

    if (perfil && perfil !== PROFILE_FUNCIONARIO) {
      form.responsible_tech = TECH_NAO_SE_APLICA
      errors.responsible_tech = ''
      closeTechDropdown()
      return
    }

    if (perfil === PROFILE_FUNCIONARIO) {
      if (upper(form.responsible_tech).trim() === TECH_NAO_SE_APLICA) {
        form.responsible_tech = ''
      }
    }
  }
)

/** ====== TECH AUTOCOMPLETE ====== */
const TECHS = [
  'ANGELICA SPRICIGO',
  'BIANCA CAPROLLI PEREIRA',
  'CARLOS EDURDO FERNANDES DA SILVA',
  'EDUARDO CESAR LOUVATO',
  'FALKNER FERREIRA DE ALMEIDA',
  'FERNANDA BENTO DA SILVA',
  'GABRIELA SANTANA GUARENTI',
  'JOÃO PEDRO ABREU TOLOI',
  'JORGE JOSE ALVES DE SOUZA',
  'JOSÉ TRAMONTINA JÚNIOR',
  'LUCAS PEDON POLZIN',
  'LUANA DE FATIMA RUARO MORAES',
  'MARIANE ROLIM DIAS',
  'MAURO ZAMPIERI DE AZEVEDO',
  'MILENA PEROTTO MARIN',
  'NIVALDO GONÇALVES DE SOUZA FILHO',
  'PEDRO RICARDO FREITAS MARQUES',
  'PLINIO ALVES DE CAMARGO JÚNIOR',
  'RAFAEL PINHEIRO DOS SANTOS',
  'RANGEL RODRIGO MOREIRA ALVES',
  'RARYCHELLE EDUARDO COSTA',
  'RODRIGO VIDOTTI MARTINS',
  'ROGERIO APARECIDO LOPES',
  'SAMARA PEREIRA DA SILVA',
  'SUELLEN FERNANDES LIMA',
  'VINICIUS GARCIA DE SOUZA',
  'YASMIM MELISSA AIALA',
  'NÃO SE APLICA',
]

const techDropdownOpen = ref(false)
const techSuggestions = ref([])
const techActiveIndex = ref(0)

function openTechDropdown() {
  techDropdownOpen.value = true
  onTechInput()
}
function closeTechDropdown() {
  techDropdownOpen.value = false
  techActiveIndex.value = 0
}
function onTechInput() {
  form.responsible_tech = upper(form.responsible_tech)
  const q = (form.responsible_tech || '').trim().toUpperCase()
  techSuggestions.value = q ? TECHS.filter((t) => t.includes(q)).slice(0, 12) : TECHS.slice(0, 12)
  techActiveIndex.value = 0
  techDropdownOpen.value = techSuggestions.value.length > 0
}
function techMove(dir) {
  if (!techDropdownOpen.value || techSuggestions.value.length === 0) return
  const max = techSuggestions.value.length - 1
  techActiveIndex.value = Math.min(max, Math.max(0, techActiveIndex.value + dir))
}
function techSelectActive() {
  if (!techDropdownOpen.value || techSuggestions.value.length === 0) return
  selectTech(techSuggestions.value[techActiveIndex.value])
}
function selectTech(name) {
  form.responsible_tech = upper(name)
  closeTechDropdown()
}

/** ====== CITY AUTOCOMPLETE (IBGE) ====== */
const cityDropdownOpen = ref(false)
const citySuggestions = ref([])
const cityActiveIndex = ref(0)
const isCityLoading = ref(false)

let cityTimer = null
let cachedIbgeCities = null

async function loadIbgeCitiesOnce() {
  if (cachedIbgeCities) return cachedIbgeCities
  const { data } = await axios.get('https://servicodados.ibge.gov.br/api/v1/localidades/municipios')
  cachedIbgeCities = data || []
  return cachedIbgeCities
}

function closeCityDropdown() {
  cityDropdownOpen.value = false
  cityActiveIndex.value = 0
  citySuggestions.value = []
}

function onCityInput() {
  form.city_search = upper(form.city_search)

  if (citySelectedLabel.value && form.city_search.trim() !== citySelectedLabel.value) {
    form.city_name = ''
    form.state_uf = ''
    form.city_ibge_code = null
    citySelectedLabel.value = ''
  }

  const term = (form.city_search || '').trim()
  if (term.length < 3) {
    closeCityDropdown()
    return
  }

  cityTimer && clearTimeout(cityTimer)
  cityTimer = setTimeout(async () => {
    isCityLoading.value = true
    try {
      const all = await loadIbgeCitiesOnce()
      const q = term.toLowerCase()

      const list = all
        .filter((m) => {
          const nome = (m?.nome || '').toLowerCase()
          const uf = (m?.microrregiao?.mesorregiao?.UF?.sigla || '').toLowerCase()
          return nome.includes(q) || `${nome} ${uf}`.includes(q) || `${nome}-${uf}`.includes(q)
        })
        .slice(0, 12)
        .map((m) => {
          const uf = m.microrregiao.mesorregiao.UF.sigla
          return {
            ibge_code: m.id,
            city_name: m.nome.toUpperCase(),
            state_uf: uf.toUpperCase(),
            label: `${m.nome.toUpperCase()} - ${uf.toUpperCase()}`,
          }
        })

      citySuggestions.value = list
      cityActiveIndex.value = 0
      cityDropdownOpen.value = list.length > 0
    } catch {
      closeCityDropdown()
    } finally {
      isCityLoading.value = false
    }
  }, 220)
}

function onCityBlur() {
  setTimeout(() => {
    closeCityDropdown()
    if (!form.city_ibge_code || !form.city_name || !form.state_uf) {
      errors.city_name = 'Selecione uma cidade válida na lista (Cidade - UF).'
    }
  }, 120)
}

function cityMove(dir) {
  if (!cityDropdownOpen.value || citySuggestions.value.length === 0) return
  const max = citySuggestions.value.length - 1
  cityActiveIndex.value = Math.min(max, Math.max(0, cityActiveIndex.value + dir))
}
function citySelectActive() {
  if (!cityDropdownOpen.value || citySuggestions.value.length === 0) return
  selectCity(citySuggestions.value[cityActiveIndex.value])
}
function selectCity(opt) {
  form.city_search = opt.label
  form.city_name = opt.city_name
  form.state_uf = opt.state_uf
  form.city_ibge_code = opt.ibge_code
  citySelectedLabel.value = opt.label
  errors.city_name = ''
  closeCityDropdown()
}

/** ====== LABEL PREVIEW HELPERS ====== */
function printLabelProfile(a) {
  return upper(a?.participant_profile || '').trim()
}
function printLabelName(a) {
  return upper(a?.name || '').trim()
}
function printLabelCity(a) {
  const c = upper(a?.city_name || '').trim()
  const uf = upper(a?.state_uf || '').trim()
  return c && uf ? `${c}-${uf}` : ''
}

/** ====== CLIENT VALIDATION ====== */
function validateForm() {
  resetErrors()

  if (!form.participant_profile) errors.participant_profile = 'Selecione o perfil do participante.'

  const n = (form.name || '').trim()
  if (n.length < 3) errors.name = 'Informe o nome completo.'

  validateCpfField()
  validatePhoneField()

  if (!form.city_ibge_code || !form.city_name || !form.state_uf) {
    errors.city_name = 'Selecione uma cidade válida na lista (Cidade - UF).'
  }

  const perfil = upper(form.participant_profile).trim()
  const t = upper(form.responsible_tech).trim()

  if (perfil === PROFILE_FUNCIONARIO) {
    if (!t) errors.responsible_tech = 'Informe o técnico responsável.'
  } else {
    if (t !== TECH_NAO_SE_APLICA) {
      form.responsible_tech = TECH_NAO_SE_APLICA
    }
  }

  return !errors.participant_profile && !errors.name && !errors.cpf && !errors.phone && !errors.city_name && !errors.responsible_tech
}

/** ====== API: CHECKIN ====== */
async function submitCheckin() {
  resetErrors()
  if (!validateForm()) {
    flash.error = 'Revise os campos em vermelho.'
    return
  }

  isSubmitting.value = true
  flash.success = ''
  flash.error = ''

  try {
    const payload = {
      participant_profile: form.participant_profile,
      name: upper(form.name),
      cpf: digitsOnly(form.cpf),
      phone: digitsOnly(form.phone),
      city_name: upper(form.city_name),
      state_uf: upper(form.state_uf),
      city_ibge_code: form.city_ibge_code,
      responsible_tech: upper(form.responsible_tech),
    }

    const { data } = await axios.post('/api/event-attendees', payload, {
      timeout: 15000,
      headers: { Accept: 'application/json' },
    })

    const attendee = data?.attendee || data?.data || data
    if (!attendee?.id) throw new Error('Resposta do cadastro não retornou attendee válido.')

    lastCreated.value = attendee
    flash.success = 'Cadastrado com sucesso.'
    openPrintModal(attendee)
    resetForm()

  } catch (err) {
    console.error(err)

    if (err?.code === 'ECONNABORTED') {
      flash.error = 'Timeout ao cadastrar (15s). O backend salvou, mas não fechou a resposta.'
      return
    }

    if (err?.response?.status === 422) {
      const apiErrors = err.response.data?.errors || {}
      errors.participant_profile = apiErrors.participant_profile?.[0] || ''
      errors.name = apiErrors.name?.[0] || ''
      errors.cpf = apiErrors.cpf?.[0] || ''
      errors.phone = apiErrors.phone?.[0] || ''
      errors.city_name = apiErrors.city_name?.[0] || errors.city_name || ''
      errors.responsible_tech = apiErrors.responsible_tech?.[0] || ''
      flash.error = 'Validação falhou.'
      return
    }

    flash.error = err?.message || 'Não foi possível cadastrar.'
  } finally {
    isSubmitting.value = false
  }
}

/** ====== LIST: carregar TODAS as páginas do paginate ====== */
async function fetchAllAttendeesFromPaginatedApi() {
  isLoadingList.value = true
  loadError.value = ''

  try {
    const all = []
    let page = 1
    const maxPages = 500 // segurança (500 * 10 = 5000 registros se perPage=10)

    while (page <= maxPages) {
      const { data } = await axios.get('/api/event-attendees', {
        params: { page },
        timeout: 20000,
        headers: { Accept: 'application/json' },
      })

      const items = data?.data || []
      all.push(...items)

      const nextUrl = data?.next_page_url
      if (!nextUrl) break

      page++
    }

    attendeesRaw.value = all
    localPage.value = 1
  } catch (e) {
    attendeesRaw.value = []
    loadError.value = 'Falha ao carregar a lista completa. Verifique o endpoint /api/event-attendees.'
    console.error(e)
  } finally {
    isLoadingList.value = false
  }
}

function openListTab() {
  activeTab.value = 'list'
  if (attendeesRaw.value.length === 0) {
    fetchAllAttendeesFromPaginatedApi()
  }
}

function onSearchClick() {
  // filtro é local: só reseta página
  localPage.value = 1

  // se por algum motivo ainda não carregou, carrega
  if (attendeesRaw.value.length === 0 && !isLoadingList.value) {
    fetchAllAttendeesFromPaginatedApi()
  }
}

function reloadAllAttendees() {
  fetchAllAttendeesFromPaginatedApi()
}

/** ====== PRINT MODAL ====== */
function openPrintModal(attendee) {
  printModal.open = true
  printModal.attendee = attendee
  printModal.loading = false
  printModal.error = ''
}
function closePrintModal() {
  printModal.open = false
  printModal.attendee = null
  printModal.loading = false
  printModal.error = ''
}

async function confirmPrint() {
  if (!printModal.attendee?.id) return

  printModal.loading = true
  printModal.error = ''

  const printUrl = `/print/attendee-label/${printModal.attendee.id}`
  const win = window.open('about:blank', '_blank', 'width=420,height=420')

  try {
    await axios.post(`/api/event-attendees/${printModal.attendee.id}/print-label`, null, { timeout: 15000 })

    if (win) {
      win.location.href = printUrl
      win.focus()
    }

    closePrintModal()
    activeTab.value = 'checkin'
  } catch (err) {
    if (win) win.close()
    printModal.error = 'Falha ao imprimir etiqueta.'
    console.error(err)
  } finally {
    printModal.loading = false
  }
}
</script>
