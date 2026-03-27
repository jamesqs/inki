<template>
  <div class="p-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
      <UButton variant="ghost" size="sm" class="mb-4" @click="navigateTo('/landing-pages')">
        <Icon name="i-lucide-arrow-left" class="w-4 h-4 mr-2" />
        Vissza a listához
      </UButton>

      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Landing Page Szerkesztő</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ form.campaignName || 'Kampányoldal szerkesztése' }}
          </p>
        </div>

        <div class="flex items-center gap-3">
          <UBadge :color="getStatusColor(form.status)" variant="subtle" size="lg">
            {{ getStatusLabel(form.status) }}
          </UBadge>

          <UButton
            v-if="form.status === 'draft'"
            :loading="publishing"
            icon="i-lucide-check"
            color="success"
            size="sm"
            @click="handlePublish"
          >
            Publikálás
          </UButton>

          <UButton :loading="saving" icon="i-lucide-save" size="sm" @click="handleSave"> Mentés </UButton>

          <UButton variant="outline" icon="i-lucide-eye" size="sm" @click="openPreview"> Előnézet </UButton>
        </div>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Editor -->
    <div v-else class="space-y-6">
      <!-- Tabs -->
      <UTabs v-model="activeTab" :items="tabs">
        <!-- Basic Settings -->
        <template #basic>
          <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <div class="grid grid-cols-2 gap-6">
              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Kampány neve * </label>
                <UInput v-model="form.campaignName" placeholder="pl. Nyári kampány 2025" size="lg" />
              </div>

              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> URL slug * </label>
                <UInput v-model="form.slug" placeholder="nyari-kampany-2025" size="lg" />
                <p class="mt-1 text-xs text-gray-500">
                  A landing page elérhető lesz:
                  <code class="bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">{{ publicUrl }}</code>
                </p>
              </div>
            </div>
          </div>
        </template>

        <!-- Hero Section -->
        <template #hero>
          <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Főcím </label>
                <UInput v-model="form.hero.title" placeholder="Üdvözöljük!" size="lg" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Alcím </label>
                <UTextarea v-model="form.hero.subtitle" placeholder="Fedezze fel szolgáltatásainkat" :rows="3" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Háttér típusa </label>
                <USelectMenu
                  v-model="form.hero.backgroundType"
                  :options="backgroundTypeOptions"
                  value-attribute="value"
                  option-attribute="label"
                  size="lg"
                />
              </div>

              <div v-if="form.hero.backgroundType === 'gradient'" class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Gradient kezdő szín
                  </label>
                  <div class="flex gap-3">
                    <UInput v-model="form.hero.gradientFrom" type="color" class="w-20 h-16" />
                    <UInput v-model="form.hero.gradientFrom" placeholder="#3b82f6" class="flex-1" />
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Gradient vég szín
                  </label>
                  <div class="flex gap-3">
                    <UInput v-model="form.hero.gradientTo" type="color" class="w-20 h-16" />
                    <UInput v-model="form.hero.gradientTo" placeholder="#1e40af" class="flex-1" />
                  </div>
                </div>
              </div>

              <div v-if="form.hero.backgroundType === 'image'">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Háttérkép URL </label>
                <UInput v-model="form.hero.backgroundImage" placeholder="https://example.com/image.jpg" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Szöveg igazítás </label>
                <USelectMenu
                  v-model="form.hero.alignment"
                  :options="alignmentOptions"
                  value-attribute="value"
                  option-attribute="label"
                  size="lg"
                />
              </div>
            </div>
          </div>
        </template>

        <!-- Content/Sections -->
        <template #content>
          <div class="space-y-6">
            <!-- Add section button -->
            <div class="flex items-center justify-between">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tartalom szekciók</h3>
              <UButton icon="i-lucide-plus" size="sm" @click="addSection"> Új szekció </UButton>
            </div>

            <!-- Empty state -->
            <div
              v-if="form.sections.length === 0"
              class="bg-white dark:bg-gray-800 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-12 text-center"
            >
              <div
                class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700"
              >
                <svg class="h-7 w-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                  />
                </svg>
              </div>
              <h4 class="text-base font-medium text-gray-900 dark:text-white mb-2">Még nincsenek szekciók</h4>
              <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                Adj hozzá tartalmi szekciókat a landing page-hez
              </p>
              <UButton icon="i-lucide-plus" @click="addSection"> Első szekció hozzáadása </UButton>
            </div>

            <!-- Sections list -->
            <div v-else class="space-y-4">
              <div
                v-for="(section, index) in form.sections"
                :key="section.id"
                class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden"
              >
                <!-- Section header -->
                <div
                  class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700"
                >
                  <div class="flex items-center gap-3">
                    <button
                      type="button"
                      class="cursor-grab p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                      title="Húzd az átrendezéshez"
                    >
                      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                      </svg>
                    </button>
                    <div>
                      <input
                        v-model="section.title"
                        type="text"
                        placeholder="Szekció címe (opcionális)"
                        class="text-sm font-medium bg-transparent border-none focus:outline-none focus:ring-0 text-gray-900 dark:text-white placeholder-gray-400"
                      />
                    </div>
                  </div>

                  <div class="flex items-center gap-2">
                    <USelectMenu
                      v-model="section.type"
                      :options="sectionTypeOptions"
                      value-attribute="value"
                      option-attribute="label"
                      size="sm"
                      class="w-32"
                    />

                    <button
                      type="button"
                      :class="[
                        'p-2 rounded transition-colors',
                        section.visible ? 'text-gray-500 hover:text-gray-700' : 'text-gray-300',
                      ]"
                      :title="section.visible ? 'Elrejtés' : 'Megjelenítés'"
                      @click="section.visible = !section.visible"
                    >
                      <svg v-if="section.visible" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                        />
                      </svg>
                      <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                        />
                      </svg>
                    </button>

                    <button
                      v-if="index > 0"
                      type="button"
                      class="p-2 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
                      title="Fel"
                      @click="moveSectionUp(index)"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                      </svg>
                    </button>

                    <button
                      v-if="index < form.sections.length - 1"
                      type="button"
                      class="p-2 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
                      title="Le"
                      @click="moveSectionDown(index)"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>

                    <button
                      type="button"
                      class="p-2 text-red-500 hover:text-red-700 transition-colors"
                      title="Törlés"
                      @click="removeSection(index)"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                        />
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- Section content -->
                <div class="p-4">
                  <!-- Text section -->
                  <div v-if="section.type === 'text' || section.type === 'custom'">
                    <UIRichEditor
                      v-model="section.content"
                      placeholder="Írj ide tartalmat..."
                      :show-toolbar="true"
                      min-height="200px"
                    />
                  </div>

                  <!-- Image section -->
                  <div v-else-if="section.type === 'image'" class="space-y-4">
                    <div>
                      <label class="block text-sm font-medium mb-2">Kép URL</label>
                      <UInput v-model="section.images![0]" placeholder="https://..." />
                    </div>
                    <div v-if="section.images?.[0]" class="rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700">
                      <img :src="section.images[0]" class="max-w-full h-auto" />
                    </div>
                  </div>

                  <!-- Gallery section -->
                  <div v-else-if="section.type === 'gallery'" class="space-y-4">
                    <div class="flex items-center justify-between">
                      <label class="text-sm font-medium">Galéria képek</label>
                      <UButton icon="i-lucide-plus" size="xs" @click="addGalleryImage(section)">
                        Kép hozzáadása
                      </UButton>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                      <div v-for="(img, imgIndex) in section.images" :key="imgIndex" class="relative group">
                        <img :src="img" class="w-full h-24 object-cover rounded-lg" />
                        <button
                          type="button"
                          class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded opacity-0 group-hover:opacity-100 transition-opacity"
                          @click="removeGalleryImage(section, imgIndex)"
                        >
                          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"
                            />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Features section -->
                  <div v-else-if="section.type === 'features'" class="space-y-4">
                    <UIRichEditor
                      v-model="section.content"
                      placeholder="Írd le a funkciókat, előnyöket..."
                      :show-toolbar="true"
                      min-height="150px"
                    />
                  </div>

                  <!-- Testimonials section -->
                  <div v-else-if="section.type === 'testimonials'" class="space-y-4">
                    <UIRichEditor
                      v-model="section.content"
                      placeholder="Add hozzá az ügyfélvéleményeket..."
                      :show-toolbar="true"
                      min-height="150px"
                    />
                  </div>
                </div>

                <!-- Section styling -->
                <div class="p-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
                  <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                      <label class="text-xs text-gray-500">Háttér:</label>
                      <input v-model="section.backgroundColor" type="color" class="w-8 h-8 rounded cursor-pointer" />
                    </div>
                    <div class="flex items-center gap-2">
                      <label class="text-xs text-gray-500">Szöveg:</label>
                      <input v-model="section.textColor" type="color" class="w-8 h-8 rounded cursor-pointer" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </template>

        <!-- Theme/Colors -->
        <template #theme>
          <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <div class="grid grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Elsődleges szín </label>
                <div class="flex gap-3">
                  <UInput v-model="form.theme.primaryColor" type="color" class="w-20 h-12" />
                  <UInput v-model="form.theme.primaryColor" placeholder="#3b82f6" class="flex-1" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Másodlagos szín </label>
                <div class="flex gap-3">
                  <UInput v-model="form.theme.secondaryColor" type="color" class="w-20 h-12" />
                  <UInput v-model="form.theme.secondaryColor" placeholder="#1e40af" class="flex-1" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Háttérszín </label>
                <div class="flex gap-3">
                  <UInput v-model="form.theme.backgroundColor" type="color" class="w-20 h-12" />
                  <UInput v-model="form.theme.backgroundColor" placeholder="#ffffff" class="flex-1" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Szöveg szín </label>
                <div class="flex gap-3">
                  <UInput v-model="form.theme.textColor" type="color" class="w-20 h-12" />
                  <UInput v-model="form.theme.textColor" placeholder="#1f2937" class="flex-1" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Kiemelő szín </label>
                <div class="flex gap-3">
                  <UInput v-model="form.theme.accentColor" type="color" class="w-20 h-12" />
                  <UInput v-model="form.theme.accentColor" placeholder="#f59e0b" class="flex-1" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Betűtípus </label>
                <USelectMenu
                  v-model="form.theme.fontFamily"
                  :options="fontFamilyOptions"
                  value-attribute="value"
                  option-attribute="label"
                />
              </div>
            </div>
          </div>
        </template>

        <!-- CTA Buttons -->
        <template #cta>
          <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-semibold">Call-to-Action gombok</h3>
              <UButton icon="i-lucide-plus" size="sm" @click="addCTA"> Új CTA gomb </UButton>
            </div>

            <div v-if="form.ctas.length === 0" class="text-center py-8 text-gray-500">Még nincs CTA gomb hozzáadva</div>

            <div v-else class="space-y-4">
              <div
                v-for="(cta, index) in form.ctas"
                :key="index"
                class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 space-y-4"
              >
                <div class="flex items-center justify-between">
                  <h4 class="font-medium">CTA #{{ index + 1 }}</h4>
                  <UButton icon="i-lucide-trash-2" size="sm" variant="ghost" color="danger" @click="removeCTA(index)" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium mb-2">Gomb szöveg</label>
                    <UInput v-model="cta.text" placeholder="Kezdjük el" />
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-2">URL</label>
                    <UInput v-model="cta.url" placeholder="https://..." />
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-2">Stílus</label>
                    <USelectMenu v-model="cta.style" :options="ctaStyleOptions" />
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-2">Méret</label>
                    <USelectMenu v-model="cta.size" :options="ctaSizeOptions" />
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-2">Pozíció</label>
                    <USelectMenu v-model="cta.position" :options="ctaPositionOptions" />
                  </div>
                </div>

                <!-- Targeting Rules -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                  <h5 class="text-sm font-medium mb-3">Targetálás (opcionális)</h5>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs mb-1">UTM Source</label>
                      <UInput v-model="cta.targetingRules!.utmSource" placeholder="google" size="sm" />
                    </div>
                    <div>
                      <label class="block text-xs mb-1">UTM Campaign</label>
                      <UInput v-model="cta.targetingRules!.utmCampaign" placeholder="summer2025" size="sm" />
                    </div>
                    <div>
                      <label class="block text-xs mb-1">User Segment</label>
                      <UInput v-model="cta.targetingRules!.userSegment" placeholder="returning" size="sm" />
                    </div>
                    <div>
                      <label class="block text-xs mb-1">Custom Param</label>
                      <UInput v-model="cta.targetingRules!.customParam" placeholder="key=value" size="sm" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </template>

        <!-- Lead Form -->
        <template #form>
          <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-lg font-semibold">Lead Capture Form</h3>
              <UToggle v-model="form.form.enabled" />
            </div>

            <div v-if="form.form.enabled" class="space-y-6">
              <div>
                <label class="block text-sm font-medium mb-2">Form címe</label>
                <UInput v-model="form.form.title" placeholder="Kapcsolatfelvétel" />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">Leírás</label>
                <UTextarea v-model="form.form.description" :rows="2" />
              </div>

              <div>
                <div class="flex items-center justify-between mb-3">
                  <label class="block text-sm font-medium">Mezők</label>
                  <UButton icon="i-lucide-plus" size="sm" @click="addFormField"> Új mező </UButton>
                </div>

                <div class="space-y-3">
                  <div
                    v-for="(field, index) in form.form.fields"
                    :key="index"
                    class="border border-gray-200 dark:border-gray-700 rounded p-3 space-y-3"
                  >
                    <div class="flex items-center justify-between">
                      <span class="text-sm font-medium">Mező #{{ index + 1 }}</span>
                      <UButton
                        icon="i-lucide-trash-2"
                        size="xs"
                        variant="ghost"
                        color="danger"
                        @click="removeFormField(index)"
                      />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                      <div>
                        <label class="block text-xs mb-1">Típus</label>
                        <USelectMenu v-model="field.type" :options="formFieldTypes" size="sm" />
                      </div>

                      <div>
                        <label class="block text-xs mb-1">Név (azonosító)</label>
                        <UInput v-model="field.name" size="sm" />
                      </div>

                      <div>
                        <label class="block text-xs mb-1">Címke</label>
                        <UInput v-model="field.label" size="sm" />
                      </div>

                      <div>
                        <label class="block text-xs mb-1">Placeholder</label>
                        <UInput v-model="field.placeholder" size="sm" />
                      </div>

                      <div class="col-span-2 flex items-center">
                        <UCheckbox v-model="field.required" label="Kötelező mező" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">Küldés gomb szövege</label>
                <UInput v-model="form.form.submitButtonText" placeholder="Küldés" />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">Webhook URL (opcionális)</label>
                <UInput v-model="form.form.webhookUrl" placeholder="https://..." />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">E-mail értesítés (opcionális)</label>
                <UInput v-model="form.form.emailNotification" type="email" placeholder="admin@example.com" />
              </div>
            </div>
          </div>
        </template>

        <!-- SEO/Meta -->
        <template #meta>
          <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium mb-2">Meta Title</label>
                <UInput v-model="form.meta.title" placeholder="Landing page title" />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">Meta Description</label>
                <UTextarea v-model="form.meta.description" :rows="3" />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">Keywords (vesszővel elválasztva)</label>
                <UInput :model-value="form.meta.keywords?.join(', ')" @update:model-value="updateKeywords" />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">OG Image URL</label>
                <UInput v-model="form.meta.ogImage" placeholder="https://..." />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2">Favicon URL</label>
                <UInput v-model="form.meta.favicon" placeholder="https://..." />
              </div>
            </div>
          </div>
        </template>
      </UTabs>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { LandingPage, LandingPageSection } from '~/types/landing-page';

definePageMeta({
  layout: 'default',
});

const route = useRoute();
const toast = useToast();
const { fetchLandingPage, updateLandingPage } = useLandingPages();

const landingPageId = computed(() => route.params.id as string);
const loading = ref(true);
const saving = ref(false);
const publishing = ref(false);

const activeTab = ref(0);

const tabs = [
  { label: 'Alapadatok', icon: 'i-lucide-settings', slot: 'basic' },
  { label: 'Hero szakasz', icon: 'i-lucide-layout', slot: 'hero' },
  { label: 'Tartalom', icon: 'i-lucide-file-text', slot: 'content' },
  { label: 'Színek/Téma', icon: 'i-lucide-palette', slot: 'theme' },
  { label: 'CTA gombok', icon: 'i-lucide-mouse-pointer-click', slot: 'cta' },
  { label: 'Lead Form', icon: 'i-lucide-clipboard-list', slot: 'form' },
  { label: 'SEO/Meta', icon: 'i-lucide-search', slot: 'meta' },
];

const form = reactive<LandingPage>({
  id: '',
  campaignName: '',
  slug: '',
  status: 'draft',
  theme: {
    primaryColor: '#3b82f6',
    secondaryColor: '#1e40af',
    backgroundColor: '#ffffff',
    textColor: '#1f2937',
    accentColor: '#f59e0b',
    fontFamily: 'Inter, system-ui, sans-serif',
  },
  hero: {
    title: '',
    subtitle: '',
    backgroundType: 'gradient',
    gradientFrom: '#3b82f6',
    gradientTo: '#1e40af',
    alignment: 'center',
  },
  ctas: [],
  sections: [],
  form: {
    enabled: false,
    title: 'Kapcsolatfelvétel',
    fields: [],
    submitButtonText: 'Küldés',
  },
  meta: {
    title: '',
    description: '',
    keywords: [],
  },
  createdAt: '',
  updatedAt: '',
});

// Options
const backgroundTypeOptions = [
  { label: 'Gradiens', value: 'gradient' },
  { label: 'Kép', value: 'image' },
  { label: 'Egyszínű', value: 'solid' },
];

const alignmentOptions = [
  { label: 'Balra', value: 'left' },
  { label: 'Középre', value: 'center' },
  { label: 'Jobbra', value: 'right' },
];

const ctaStyleOptions = [
  { label: 'Elsődleges', value: 'primary' },
  { label: 'Másodlagos', value: 'secondary' },
  { label: 'Körvonalazott', value: 'outline' },
];

const ctaSizeOptions = [
  { label: 'Kicsi', value: 'sm' },
  { label: 'Közepes', value: 'md' },
  { label: 'Nagy', value: 'lg' },
];

const ctaPositionOptions = [
  { label: 'Hero', value: 'hero' },
  { label: 'Szakasz', value: 'section' },
  { label: 'Lábléc', value: 'footer' },
];

const formFieldTypes = [
  { label: 'Szöveg', value: 'text' },
  { label: 'E-mail', value: 'email' },
  { label: 'Telefon', value: 'phone' },
  { label: 'Textarea', value: 'textarea' },
  { label: 'Legördülő', value: 'select' },
];

const fontFamilyOptions = [
  { label: 'Inter', value: 'Inter, system-ui, sans-serif' },
  { label: 'Arial', value: 'Arial, sans-serif' },
  { label: 'Georgia', value: 'Georgia, serif' },
  { label: 'Verdana', value: 'Verdana, sans-serif' },
  { label: 'Trebuchet MS', value: '"Trebuchet MS", sans-serif' },
  { label: 'Times New Roman', value: '"Times New Roman", serif' },
];

const sectionTypeOptions = [
  { label: 'Szöveg', value: 'text' },
  { label: 'Kép', value: 'image' },
  { label: 'Galéria', value: 'gallery' },
  { label: 'Funkciók', value: 'features' },
  { label: 'Vélemények', value: 'testimonials' },
  { label: 'Egyedi HTML', value: 'custom' },
];

// Computed
const publicUrl = computed(() => {
  return `https://yourdomain.com/l/${form.slug}`;
});

// Load landing page
const loadLandingPage = async () => {
  loading.value = true;
  try {
    const data = await fetchLandingPage(landingPageId.value);
    Object.assign(form, data);
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült betölteni a landing page-t';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
    navigateTo('/landing-pages');
  } finally {
    loading.value = false;
    await nextTick();
    activeTab.value = 0;
  }
};

// Save
const handleSave = async () => {
  saving.value = true;
  try {
    await updateLandingPage(landingPageId.value, form);
    toast.add({
      title: 'Mentve',
      description: 'A változtatások sikeresen mentve',
      color: 'success',
    });
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült menteni';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  } finally {
    saving.value = false;
  }
};

// Publish
const handlePublish = async () => {
  publishing.value = true;
  try {
    await updateLandingPage(landingPageId.value, { ...form, status: 'published' });
    form.status = 'published';
    toast.add({
      title: 'Publikálva',
      description: 'A landing page élő',
      color: 'success',
    });
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült publikálni';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  } finally {
    publishing.value = false;
  }
};

// Preview
const openPreview = () => {
  window.open(`/landing-pages/${landingPageId.value}/preview`, '_blank');
};

// CTA management
const addCTA = () => {
  form.ctas.push({
    text: 'Kezdjük el',
    url: '#',
    style: 'primary',
    size: 'lg',
    position: 'hero',
    targetingRules: {},
  });
};

const removeCTA = (index: number) => {
  form.ctas.splice(index, 1);
};

// Form field management
const addFormField = () => {
  form.form.fields.push({
    name: '',
    type: 'text',
    label: '',
    required: false,
  });
};

const removeFormField = (index: number) => {
  form.form.fields.splice(index, 1);
};

// Section management
const addSection = () => {
  form.sections.push({
    id: `section_${Date.now()}`,
    type: 'text',
    title: '',
    content: '',
    images: [],
    backgroundColor: '#ffffff',
    textColor: '#1f2937',
    order: form.sections.length,
    visible: true,
  });
};

const removeSection = (index: number) => {
  form.sections.splice(index, 1);
  // Update order
  form.sections.forEach((s, i) => {
    s.order = i;
  });
};

const moveSectionUp = (index: number) => {
  if (index > 0) {
    const temp = form.sections[index];
    form.sections[index] = form.sections[index - 1];
    form.sections[index - 1] = temp;
    // Update order
    form.sections.forEach((s, i) => {
      s.order = i;
    });
  }
};

const moveSectionDown = (index: number) => {
  if (index < form.sections.length - 1) {
    const temp = form.sections[index];
    form.sections[index] = form.sections[index + 1];
    form.sections[index + 1] = temp;
    // Update order
    form.sections.forEach((s, i) => {
      s.order = i;
    });
  }
};

const addGalleryImage = (section: LandingPageSection) => {
  const url = window.prompt('Kép URL:');
  if (url) {
    if (!section.images) {
      section.images = [];
    }
    section.images.push(url);
  }
};

const removeGalleryImage = (section: LandingPageSection, index: number) => {
  section.images?.splice(index, 1);
};

// Keywords
const updateKeywords = (value: string) => {
  form.meta.keywords = value
    .split(',')
    .map((k) => k.trim())
    .filter((k) => k);
};

// Utilities
const getStatusColor = (status: string) => {
  switch (status) {
    case 'published':
      return 'green';
    case 'draft':
      return 'yellow';
    case 'archived':
      return 'gray';
    default:
      return 'gray';
  }
};

const getStatusLabel = (status: string) => {
  switch (status) {
    case 'published':
      return 'Publikált';
    case 'draft':
      return 'Vázlat';
    case 'archived':
      return 'Archivált';
    default:
      return status;
  }
};

// Load on mount
onMounted(() => {
  loadLandingPage();
});
</script>
