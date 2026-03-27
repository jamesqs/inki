<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-200"
      leave-active-class="transition-opacity duration-200"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div v-if="isModalOpen" class="fixed inset-0 z-[9999] overflow-y-auto">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="handleClose"></div>

        <!-- Modal -->
        <div class="flex min-h-full items-center justify-center p-4">
          <Transition
            enter-active-class="transition-all duration-200"
            leave-active-class="transition-all duration-200"
            enter-from-class="opacity-0 scale-95"
            leave-to-class="opacity-0 scale-95"
          >
            <div
              v-if="isModalOpen"
              class="relative w-full max-w-2xl rounded-xl bg-white shadow-2xl dark:bg-gray-800"
              @click.stop
            >
              <!-- Header -->
              <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                  {{ isEditMode ? $t('attributes.edit_attribute') : $t('attributes.create_attribute') }}
                </h3>
                <button
                  class="rounded-lg p-1 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                  @click="handleClose"
                >
                  <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <!-- Body -->
              <div class="max-h-[70vh] overflow-y-auto px-6 py-4">
                <div class="space-y-4">
                  <!-- Attribute Name -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      {{ $t('attributes.attribute_name') }} <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newAttribute.name"
                      type="text"
                      :placeholder="$t('attributes.enter_attribute_name')"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.name
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
                  </div>

                  <!-- Attribute Type -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      {{ $t('attributes.attribute_type') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select
                        v-model="newAttribute.type"
                        class="w-full appearance-none rounded-lg border bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white"
                        :class="
                          errors.type
                            ? 'border-red-500 focus:ring-red-500/20'
                            : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                        "
                      >
                        <option value="" disabled>{{ $t('attributes.select_attribute_type') }}</option>
                        <option v-for="option in attributeTypeOptions" :key="option.value" :value="option.value">
                          {{ option.label }}
                        </option>
                      </select>
                      <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="errors.type" class="mt-1 text-sm text-red-500">{{ errors.type }}</p>
                  </div>

                  <!-- Unit (only for string/number types) -->
                  <div v-if="newAttribute.type === 'string' || newAttribute.type === 'number'">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Mértékegység
                    </label>
                    <input
                      v-model="newAttribute.unit"
                      type="text"
                      placeholder="pl. M HUF, kWh, m², km"
                      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                    />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      Az érték után megjelenő egység (opcionális)
                    </p>
                  </div>

                  <!-- Attribute Settings -->
                  <div
                    class="space-y-3 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900"
                  >
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
                      {{ $t('attributes.field_settings') }}
                    </h4>
                    <div class="flex items-start gap-6">
                      <label class="flex items-center gap-2">
                        <input
                          v-model="newAttribute.is_required"
                          type="checkbox"
                          class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800"
                        />
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $t('attributes.is_required') }}</span>
                      </label>
                      <label class="flex items-center gap-2">
                        <input
                          v-model="newAttribute.is_searchable"
                          type="checkbox"
                          class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800"
                        />
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{
                          $t('attributes.is_searchable')
                        }}</span>
                      </label>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400">
                      {{ $t('attributes.field_settings_description') }}
                    </p>
                  </div>

                  <!-- Select Options Section -->
                  <div
                    v-if="newAttribute.type === 'select' || newAttribute.type === 'multiple'"
                    class="space-y-4 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900"
                  >
                    <h4 class="font-semibold text-gray-900 dark:text-white">
                      {{
                        newAttribute.type === 'multiple'
                          ? $t('attributes.multiple_select_options')
                          : $t('attributes.select_options')
                      }}
                    </h4>

                    <!-- Existing Options -->
                    <div v-if="newAttribute.options.length > 0" class="space-y-2">
                      <div v-for="(option, index) in newAttribute.options" :key="index" class="flex items-center gap-2">
                        <input
                          v-model="newAttribute.options[index]"
                          type="text"
                          :placeholder="$t('attributes.option_value')"
                          class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        />
                        <button
                          class="rounded-full bg-red-100 p-2 text-red-600 transition-colors hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-900/50"
                          @click="removeOption(index)"
                        >
                          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

                    <!-- Add New Option -->
                    <div class="flex items-center gap-2">
                      <input
                        v-model="newOptionValue"
                        type="text"
                        :placeholder="$t('attributes.add_new_option')"
                        class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        @keyup.enter="addOption"
                      />
                      <button
                        class="rounded-full bg-green-100 p-2 text-green-600 transition-colors hover:bg-green-200 dark:bg-green-900/30 dark:text-green-400 dark:hover:bg-green-900/50"
                        @click="addOption"
                      >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                      </button>
                    </div>

                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $t('attributes.options_description') }}</p>
                  </div>

                  <!-- Conditional Display Rules Section -->
                  <div
                    v-if="newAttribute.type === 'boolean' || newAttribute.type === 'select'"
                    class="space-y-4 rounded-lg border border-purple-200 bg-purple-50 p-4 dark:border-purple-800 dark:bg-purple-900/20"
                  >
                    <div class="flex items-center justify-between">
                      <div>
                        <h4 class="flex items-center gap-2 font-semibold text-gray-900 dark:text-white">
                          <svg
                            class="h-4 w-4 text-purple-600 dark:text-purple-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
                            />
                          </svg>
                          {{ $t('attributes.conditional_fields') }}
                        </h4>
                        <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                          {{ $t('attributes.conditional_fields_description') }}
                        </p>
                      </div>
                      <button
                        class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-purple-100 dark:hover:bg-purple-800/50"
                        @click="showConditionalSection = !showConditionalSection"
                      >
                        <svg
                          :class="['h-4 w-4 transition-transform', showConditionalSection ? 'rotate-180' : '']"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </button>
                    </div>

                    <div v-if="showConditionalSection" class="mt-4 space-y-4">
                      <!-- For Boolean Type -->
                      <div v-if="newAttribute.type === 'boolean'" class="space-y-4">
                        <div
                          class="rounded-lg border border-purple-200 bg-white p-4 dark:border-purple-700 dark:bg-gray-800"
                        >
                          <h5 class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white">
                            <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                              />
                            </svg>
                            {{ $t('attributes.when_true') }}
                          </h5>
                          <div class="space-y-2">
                            <label class="text-xs text-gray-600 dark:text-gray-400">{{
                              $t('attributes.show_these_fields')
                            }}</label>
                            <UFormMultiSelectMenu
                              v-model="conditionalFieldsTrue"
                              :options="availableFieldsForLinking"
                              placeholder="Mező keresése..."
                            />
                            <button
                              class="flex items-center gap-1 text-sm text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300"
                              @click="openQuickCreateForCondition('true')"
                            >
                              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 4v16m8-8H4"
                                />
                              </svg>
                              {{ $t('attributes.create_new_field') }}
                            </button>
                          </div>
                        </div>

                        <div
                          class="rounded-lg border border-purple-200 bg-white p-4 dark:border-purple-700 dark:bg-gray-800"
                        >
                          <h5 class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white">
                            <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                              />
                            </svg>
                            {{ $t('attributes.when_false') }}
                          </h5>
                          <div class="space-y-2">
                            <label class="text-xs text-gray-600 dark:text-gray-400">{{
                              $t('attributes.show_these_fields')
                            }}</label>
                            <UFormMultiSelectMenu
                              v-model="conditionalFieldsFalse"
                              :options="availableFieldsForLinking"
                              placeholder="Mező keresése..."
                            />
                            <button
                              class="flex items-center gap-1 text-sm text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300"
                              @click="openQuickCreateForCondition('false')"
                            >
                              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 4v16m8-8H4"
                                />
                              </svg>
                              {{ $t('attributes.create_new_field') }}
                            </button>
                          </div>
                        </div>
                      </div>

                      <!-- For Select Type -->
                      <div v-if="newAttribute.type === 'select' && newAttribute.options.length > 0" class="space-y-3">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                          {{ $t('attributes.link_fields_to_options') }}
                        </p>

                        <div
                          v-for="(option, index) in newAttribute.options"
                          :key="index"
                          class="rounded-lg border border-purple-200 bg-white p-4 dark:border-purple-700 dark:bg-gray-800"
                        >
                          <h5 class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white">
                            <svg class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h16M4 18h16"
                              />
                            </svg>
                            {{ $t('attributes.when_option_selected', { option }) }}
                          </h5>
                          <div class="space-y-2">
                            <label class="text-xs text-gray-600 dark:text-gray-400">{{
                              $t('attributes.show_these_fields')
                            }}</label>
                            <UFormMultiSelectMenu
                              v-model="conditionalFieldsMap[option]"
                              :options="availableFieldsForLinking"
                              placeholder="Mező keresése..."
                            />
                            <button
                              class="flex items-center gap-1 text-sm text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300"
                              @click="openQuickCreateForCondition(option)"
                            >
                              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 4v16m8-8H4"
                                />
                              </svg>
                              {{ $t('attributes.create_new_field') }}
                            </button>
                          </div>
                        </div>
                      </div>

                      <!-- Preview Summary -->
                      <div
                        v-if="hasAnyConditionalFields"
                        class="rounded-lg border border-purple-200 bg-purple-50 p-3 dark:border-purple-700 dark:bg-purple-900/30"
                      >
                        <div class="flex items-start gap-2">
                          <svg
                            class="mt-0.5 h-4 w-4 text-purple-600 dark:text-purple-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                          </svg>
                          <div class="text-sm">
                            <p class="font-medium text-purple-900 dark:text-purple-200">
                              {{ $t('attributes.conditional_rules_summary') }}
                            </p>
                            <ul class="mt-2 list-inside list-disc space-y-1 text-purple-700 dark:text-purple-300">
                              <li v-if="newAttribute.type === 'boolean' && conditionalFieldsTrue?.length">
                                {{ $t('attributes.summary_when_true', { count: conditionalFieldsTrue.length }) }}
                              </li>
                              <li v-if="newAttribute.type === 'boolean' && conditionalFieldsFalse?.length">
                                {{ $t('attributes.summary_when_false', { count: conditionalFieldsFalse.length }) }}
                              </li>
                              <template v-if="newAttribute.type === 'select'">
                                <li v-for="(fields, option) in conditionalFieldsMap" :key="option">
                                  {{ $t('attributes.summary_when_option', { option, count: fields?.length || 0 }) }}
                                </li>
                              </template>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Footer -->
              <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <button
                  class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                  @click="handleClose"
                >
                  {{ $t('common.cancel') }}
                </button>
                <button
                  :disabled="isSubmitting"
                  class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                  @click="createOrUpdateAttribute"
                >
                  <svg v-if="isSubmitting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                  </svg>
                  {{ isEditMode ? $t('attributes.update_attribute') : $t('attributes.create_attribute_button') }}
                </button>
              </div>
            </div>
          </Transition>
        </div>
      </div>
    </Transition>

    <!-- Quick Create Field Modal -->
    <Transition
      enter-active-class="transition-opacity duration-200"
      leave-active-class="transition-opacity duration-200"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div v-if="showQuickCreateField" class="fixed inset-0 z-[10000] overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showQuickCreateField = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
          <div class="relative w-full max-w-md rounded-xl bg-white shadow-2xl dark:bg-gray-800" @click.stop>
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                {{ $t('attributes.quick_create_field') }}
              </h3>
              <button
                class="rounded-lg p-1 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700"
                @click="showQuickCreateField = false"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <div class="px-6 py-4">
              <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $t('attributes.quick_create_description') }}</p>

                <div>
                  <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ $t('attributes.field_name') }} <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="quickCreateField.name"
                    type="text"
                    :placeholder="$t('attributes.enter_field_name')"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                  />
                </div>

                <div>
                  <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ $t('attributes.field_type') }} <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <select
                      v-model="quickCreateField.type"
                      class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                    >
                      <option value="" disabled>{{ $t('attributes.select_field_type') }}</option>
                      <option value="boolean">{{ $t('attributes.type_boolean') }}</option>
                      <option value="select">{{ $t('attributes.type_select') }}</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Quick field options for select type -->
                <div v-if="quickCreateField.type === 'select'" class="space-y-2">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">{{
                    $t('attributes.options')
                  }}</label>
                  <div class="space-y-2">
                    <div v-for="(opt, idx) in quickCreateField.options" :key="idx" class="flex gap-2">
                      <input
                        v-model="quickCreateField.options[idx]"
                        type="text"
                        :placeholder="$t('attributes.option_value')"
                        class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                      />
                      <button
                        class="rounded-full bg-red-100 p-2 text-red-600 transition-colors hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400"
                        @click="quickCreateField.options.splice(idx, 1)"
                      >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                  <button
                    class="flex items-center gap-1 text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                    @click="quickCreateField.options.push('')"
                  >
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ $t('attributes.add_option') }}
                  </button>
                </div>
              </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
              <button
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="showQuickCreateField = false"
              >
                {{ $t('common.cancel') }}
              </button>
              <button
                :disabled="isCreatingQuickField"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                @click="createQuickField"
              >
                <svg v-if="isCreatingQuickField" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                  />
                </svg>
                {{ $t('attributes.create_and_link') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
const props = defineProps({
  attributeId: {
    type: Number,
    default: null,
  },
  show: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['attribute-created', 'attribute-updated', 'close']);

const { t } = useI18n();
const authStore = useAuthStore();
const toast = useToast();
const isEditMode = computed(() => props.attributeId !== null);

// Attribute type options for SelectMenu
const attributeTypeOptions = [
  { label: 'Szöveg', value: 'string' },
  { label: 'Szám', value: 'number' },
  { label: 'Igen / Nem', value: 'boolean' },
  { label: 'Legördülő', value: 'select' },
  { label: 'Legördülő több választással', value: 'multiple' },
  { label: 'Checkbox', value: 'checkbox' },
];

const isModalOpen = ref(false);
const isSubmitting = ref(false);
const isLoading = ref(false);

const newAttribute = ref({
  name: '',
  type: '',
  unit: '',
  options: [] as string[],
  is_required: false,
  is_searchable: false,
});

// Conditional fields - store as arrays
const conditionalFieldsTrue = ref<number[]>([]);
const conditionalFieldsFalse = ref<number[]>([]);
const conditionalFieldsMap = ref<Record<string, number[]>>({});

const errors = ref({
  name: '',
  type: '',
});

const newOptionValue = ref('');
const showConditionalSection = ref(false);
const showQuickCreateField = ref(false);
const isLoadingAttributes = ref(false);
const isCreatingQuickField = ref(false);
interface AttributeListItem {
  id: number;
  name: string;
  type: string;
  slug?: string;
  options?: string[];
}

const allAttributes = ref<AttributeListItem[]>([]);
const currentConditionContext = ref<string | null>(null);

// Quick create field state
const quickCreateField = ref({
  name: '',
  type: '',
  options: [] as string[],
});

// Computed properties
const availableFieldsForLinking = computed(() => {
  return allAttributes.value.map((attr) => ({
    label: `${attr.name} (${attr.type})`,
    value: attr.id,
  }));
});

const hasAnyConditionalFields = computed(() => {
  if (newAttribute.value.type === 'boolean') {
    return conditionalFieldsTrue.value?.length > 0 || conditionalFieldsFalse.value?.length > 0;
  }
  if (newAttribute.value.type === 'select') {
    return Object.values(conditionalFieldsMap.value).some((fields) => fields?.length > 0);
  }
  return false;
});

const openQuickCreateForCondition = (condition: string) => {
  currentConditionContext.value = condition;
  showQuickCreateField.value = true;
};

// Fetch all attributes for conditional parent selection
const fetchAllAttributes = async () => {
  isLoadingAttributes.value = true;
  try {
    const response = await fetch(`/api/attributes?raw`);
    if (!response.ok) {
      console.error(`Error fetching attributes: HTTP ${response.status}`);
      return;
    }
    const data = await response.json();
    allAttributes.value = data.data || data || [];
  } catch (err) {
    console.error('Error fetching attributes:', err);
  } finally {
    isLoadingAttributes.value = false;
  }
};

// Quick create field function
const createQuickField = async () => {
  if (!quickCreateField.value.name || !quickCreateField.value.type) {
    toast.add({
      title: t('common.validation_error'),
      description: t('attributes.fill_required_fields'),
      color: 'error',
    });
    return;
  }

  if (quickCreateField.value.type === 'select' && quickCreateField.value.options.length === 0) {
    toast.add({
      title: t('common.validation_error'),
      description: t('attributes.add_one_option'),
      color: 'error',
    });
    return;
  }

  const token = authStore.token;
  if (!token) {
    toast.add({
      title: t('common.error'),
      description: t('common.auth_required'),
      color: 'error',
    });
    return;
  }

  isCreatingQuickField.value = true;

  try {
    const response = await fetch(`/api/attributes`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        name: quickCreateField.value.name,
        type: quickCreateField.value.type,
        options: quickCreateField.value.options.filter((opt) => opt.trim() !== ''),
      }),
    });

    if (!response.ok) {
      const errorData = await response.json();
      toast.add({
        title: t('common.error'),
        description: errorData.message || t('attributes.failed_to_create_field'),
        color: 'error',
      });
      return;
    }

    const data = await response.json();
    const newFieldId = data.data.id;

    toast.add({
      title: t('common.success'),
      description: t('attributes.field_created_and_linked'),
      color: 'success',
    });

    // Refresh attributes list
    await fetchAllAttributes();

    // Add the new field to the appropriate condition
    if (currentConditionContext.value) {
      if (currentConditionContext.value === 'true') {
        conditionalFieldsTrue.value.push(newFieldId);
      } else if (currentConditionContext.value === 'false') {
        conditionalFieldsFalse.value.push(newFieldId);
      } else {
        // It's a select option
        if (!conditionalFieldsMap.value[currentConditionContext.value]) {
          conditionalFieldsMap.value[currentConditionContext.value] = [];
        }
        conditionalFieldsMap.value[currentConditionContext.value].push(newFieldId);
      }
    }

    // Reset quick create form
    quickCreateField.value = { name: '', type: '', options: [] };
    currentConditionContext.value = null;
    showQuickCreateField.value = false;
  } catch (error) {
    console.error('Error:', error);
    toast.add({
      title: t('common.error'),
      description: error instanceof Error ? error.message : t('attributes.failed_to_create_field'),
      color: 'error',
    });
  } finally {
    isCreatingQuickField.value = false;
  }
};

// Watch the show prop to open the modal
watch(
  () => props.show,
  (newVal) => {
    if (newVal) {
      isModalOpen.value = true;
    }
  },
);

// Watch options changes to initialize/clean conditional_fields_map
// Using spread [...] in the getter so Vue captures separate snapshots for oldOptions/newOptions,
// avoiding the Vue 3 deep-watch pitfall where both args reference the same mutable array.
watch(
  () => [...newAttribute.value.options],
  (newOptions, oldOptions) => {
    if (newAttribute.value.type === 'select') {
      // Initialize map for new options
      newOptions.forEach((option) => {
        if (!conditionalFieldsMap.value[option]) {
          conditionalFieldsMap.value[option] = [];
        }
      });

      // Remove map entries for deleted/renamed options
      if (oldOptions) {
        oldOptions.forEach((oldOption) => {
          if (!newOptions.includes(oldOption)) {
            const { [oldOption]: _, ...rest } = conditionalFieldsMap.value;
            conditionalFieldsMap.value = rest;
          }
        });
      }
    }
  },
);

// Options management functions
const addOption = () => {
  if (newOptionValue.value.trim()) {
    newAttribute.value.options.push(newOptionValue.value.trim());
    newOptionValue.value = '';
  }
};

const removeOption = (index: number) => {
  newAttribute.value.options.splice(index, 1);
};

// Close modal function
const handleClose = () => {
  isModalOpen.value = false;
  resetForm();
  emit('close');
};

// Validation function
const validateForm = () => {
  errors.value = { name: '', type: '' };
  let isValid = true;

  if (!newAttribute.value.name || newAttribute.value.name.trim() === '') {
    errors.value.name = t('attributes.name_required');
    isValid = false;
  }

  if (!newAttribute.value.type) {
    errors.value.type = t('attributes.type_required');
    isValid = false;
  }

  if (
    (newAttribute.value.type === 'select' || newAttribute.value.type === 'multiple') &&
    newAttribute.value.options.length === 0
  ) {
    toast.add({
      title: t('common.validation_error'),
      description: t('attributes.add_one_option_select'),
      color: 'error',
    });
    isValid = false;
  }

  return isValid;
};

// Reset form function
const resetForm = () => {
  newAttribute.value = {
    name: '',
    type: '',
    unit: '',
    options: [],
    is_required: false,
    is_searchable: false,
  };
  conditionalFieldsTrue.value = [];
  conditionalFieldsFalse.value = [];
  conditionalFieldsMap.value = {};
  newOptionValue.value = '';
  errors.value = { name: '', type: '' };
  showConditionalSection.value = false;
};

// Clear options when type changes from 'select' or 'multiple select' to something else
watch(
  () => newAttribute.value.type,
  (newType) => {
    if (newType !== 'select' && newType !== 'multiple') {
      newAttribute.value.options = [];
    }
  },
);

// Watch for modal close to reset form
watch(isModalOpen, (newValue) => {
  if (!newValue) {
    emit('close');
  }
});

// Load attribute data when attributeId is present
onMounted(async () => {
  isModalOpen.value = true;

  // Fetch all attributes for conditional parent selection
  await fetchAllAttributes();

  // If we have an attributeId, fetch the data
  if (props.attributeId) {
    await fetchAndPopulateAttribute(props.attributeId);
  }
});

// Function to fetch and populate attribute data
const fetchAndPopulateAttribute = async (id: number) => {
  isLoading.value = true;
  try {
    const response = await fetch(`/api/attributes/${id}`);
    if (!response.ok) {
      console.error(`Error fetching attribute: HTTP ${response.status}`);
      toast.add({
        title: t('common.error'),
        description: t('attributes.failed_to_load'),
        color: 'error',
      });
      return;
    }
    const data = await response.json();

    // Populate the form with the retrieved data
    newAttribute.value.name = data.data.name;
    newAttribute.value.type = data.data.type;
    newAttribute.value.unit = data.data.unit || '';
    newAttribute.value.options = Array.isArray(data.data.options) ? [...data.data.options] : [];
    newAttribute.value.is_required = data.data.is_required || false;
    newAttribute.value.is_searchable = data.data.is_searchable || false;

    // Set conditional fields
    conditionalFieldsTrue.value = Array.isArray(data.data.conditional_fields_true)
      ? [...data.data.conditional_fields_true]
      : [];
    conditionalFieldsFalse.value = Array.isArray(data.data.conditional_fields_false)
      ? [...data.data.conditional_fields_false]
      : [];

    // Only keep map entries whose keys match current valid options (cleans up stale partial-string keys)
    const rawMap: Record<string, number[]> = data.data.conditional_fields_map
      ? { ...data.data.conditional_fields_map }
      : {};
    const validOptions = newAttribute.value.options;
    const cleanedMap: Record<string, number[]> = {};
    validOptions.forEach((opt) => {
      cleanedMap[opt] = Array.isArray(rawMap[opt]) ? rawMap[opt] : [];
    });
    conditionalFieldsMap.value = cleanedMap;

    // If has conditional fields, open the conditional section
    if (
      conditionalFieldsTrue.value.length > 0 ||
      conditionalFieldsFalse.value.length > 0 ||
      Object.keys(conditionalFieldsMap.value).length > 0
    ) {
      showConditionalSection.value = true;
    }
  } catch (err) {
    console.error('Error fetching attribute:', err);
  } finally {
    isLoading.value = false;
  }
};

// Create or update attribute
const createOrUpdateAttribute = async () => {
  if (!validateForm()) {
    return;
  }

  const token = authStore.token;
  if (!token) {
    toast.add({
      title: t('common.error'),
      description: t('common.auth_required'),
      color: 'error',
    });
    return;
  }

  isSubmitting.value = true;

  try {
    // Determine if we're creating or updating
    const isUpdate = props.attributeId !== null && props.attributeId > 0;
    const url = isUpdate ? `/api/attributes/${props.attributeId}` : `/api/attributes`;

    // Prepare payload
    const ensureNumberArray = (value: unknown): number[] => {
      if (value == null) return [];
      if (typeof value === 'number') return [value];
      if (typeof value === 'string') {
        const parsed = parseInt(value);
        return isNaN(parsed) ? [] : [parsed];
      }
      if (!Array.isArray(value)) return [];
      return (value as unknown[])
        .map((v: unknown) => {
          if (typeof v === 'object' && v !== null && 'value' in v) {
            const obj = v as { value: unknown };
            return typeof obj.value === 'string' ? parseInt(obj.value) : (obj.value as number);
          }
          if (typeof v === 'string') return parseInt(v);
          return v as number;
        })
        .filter((v: number) => !isNaN(v));
    };

    const payload = {
      name: newAttribute.value.name,
      type: newAttribute.value.type,
      unit: newAttribute.value.unit || null,
      options: newAttribute.value.options || [],
      is_required: newAttribute.value.is_required || false,
      is_searchable: newAttribute.value.is_searchable || false,
      conditional_fields_true: ensureNumberArray(conditionalFieldsTrue.value),
      conditional_fields_false: ensureNumberArray(conditionalFieldsFalse.value),
      conditional_fields_map: (() => {
        const map: Record<string, number[]> = {};
        const validOptionKeys = new Set(newAttribute.value.options);
        Object.keys(conditionalFieldsMap.value).forEach((key) => {
          if (validOptionKeys.has(key)) {
            map[key] = ensureNumberArray(conditionalFieldsMap.value[key]);
          }
        });
        return map;
      })(),
    };

    const response = await fetch(url, {
      method: isUpdate ? 'PUT' : 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    if (!response.ok) {
      const errorData = await response.json();
      toast.add({
        title: t('common.error'),
        description: errorData.message || t('attributes.failed_to_save'),
        color: 'error',
      });
      return;
    }

    toast.add({
      title: t('common.success'),
      description: isUpdate ? t('attributes.attribute_updated') : t('attributes.attribute_created'),
      color: 'success',
    });

    // Emit the appropriate event
    if (isUpdate) {
      emit('attribute-updated');
    } else {
      emit('attribute-created');
    }

    handleClose();
  } catch (error) {
    console.error('Error:', error);
    toast.add({
      title: t('common.error'),
      description: t('attributes.failed_to_save'),
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};
</script>
