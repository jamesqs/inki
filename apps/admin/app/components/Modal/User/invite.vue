<template>
  <UModal v-model="isModalOpen" title="Új felhasználó meghívása" size="md" @close="handleClose">
    <div class="space-y-4">
      <!-- First Name -->
      <UFormText
        v-model="newUser.first_name"
        label="Keresztnév"
        placeholder="Add meg a keresztnevet"
        required
        :error="errors.first_name"
      />

      <!-- Last Name -->
      <UFormText
        v-model="newUser.last_name"
        label="Vezetéknév"
        placeholder="Add meg a vezetéknevet"
        required
        :error="errors.last_name"
      />

      <!-- Email -->
      <UFormText
        v-model="newUser.email"
        label="Email"
        placeholder="Enter user's email"
        type="email"
        required
        :error="errors.email"
      />

      <!-- Role -->
      <UFormSelectMenu
        v-model="newUser.role"
        label="Szerepkör"
        :options="roleOptions"
        placeholder="Válassz szerepkört"
        required
        :error="errors.role"
      />

      <!-- Company (conditional) -->
      <UFormSelectMenu
        v-if="newUser.role && newUser.role !== 'admin'"
        v-model="newUser.company_id"
        label="Cég"
        :options="companyOptions"
        placeholder="Válassz céget"
        :error="errors.company_id"
      />
    </div>

    <template #footer>
      <div class="flex justify-end gap-3">
        <UButton variant="outline" @click="handleClose"> Mégse </UButton>
        <UButton variant="primary" :loading="isSubmitting" @click="inviteUser"> Meghívó küldése </UButton>
      </div>
    </template>
  </UModal>
</template>

<script setup lang="ts">
const emit = defineEmits(['user-invited', 'close']);
const authStore = useAuthStore();
const companiesStore = useCompaniesStore();

const isModalOpen = ref(false);
const isSubmitting = ref(false);

const newUser = ref({
  first_name: '',
  last_name: '',
  email: '',
  role: '',
  company_id: '' as string | number,
});

const errors = ref({
  first_name: '',
  last_name: '',
  email: '',
  role: '',
  company_id: '',
});

// Role options
const roleOptions = [
  { label: 'Felhasználó', value: 'user' },
  { label: 'Céges felhasználó', value: 'company-user' },
  { label: 'Admin', value: 'admin' },
];

// Company options
const companyOptions = computed(() => {
  return companiesStore.companies.map((company) => ({
    label: company.name,
    value: String(company.id),
  }));
});

// Validation function
const validateForm = () => {
  errors.value = {
    first_name: '',
    last_name: '',
    email: '',
    role: '',
    company_id: '',
  };
  let isValid = true;

  if (!newUser.value.first_name || newUser.value.first_name.trim() === '') {
    errors.value.first_name = 'First name is required';
    isValid = false;
  }

  if (!newUser.value.last_name || newUser.value.last_name.trim() === '') {
    errors.value.last_name = 'Last name is required';
    isValid = false;
  }

  if (!newUser.value.email || newUser.value.email.trim() === '') {
    errors.value.email = 'Email is required';
    isValid = false;
  }

  if (!newUser.value.role || newUser.value.role.trim() === '') {
    errors.value.role = 'Role is required';
    isValid = false;
  }

  if (newUser.value.role !== 'admin' && !newUser.value.company_id) {
    errors.value.company_id = 'Company is required for non-admin users';
    isValid = false;
  }

  return isValid;
};

// Close modal function
const handleClose = () => {
  isModalOpen.value = false;
  resetForm();
  emit('close');
};

// Reset form function
const resetForm = () => {
  newUser.value = {
    first_name: '',
    last_name: '',
    email: '',
    role: '',
    company_id: '',
  };
  errors.value = {
    first_name: '',
    last_name: '',
    email: '',
    role: '',
    company_id: '',
  };
};

// Invite user function
const inviteUser = async () => {
  if (!validateForm()) {
    return;
  }

  const token = authStore.token;
  if (!token) {
    useToast().add({
      title: 'Error',
      description: 'Authentication token not found',
      color: 'error',
    });
    return;
  }

  isSubmitting.value = true;

  try {
    // Prepare payload
    const payload: Record<string, string | number> = {
      first_name: newUser.value.first_name,
      last_name: newUser.value.last_name,
      email: newUser.value.email,
      role: newUser.value.role,
    };

    // Only include company_id if role is not admin
    if (newUser.value.role !== 'admin' && newUser.value.company_id) {
      payload.company_id =
        typeof newUser.value.company_id === 'string' ? parseInt(newUser.value.company_id) : newUser.value.company_id;
    }

    const response = await fetch(`/api/users/invite`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    if (!response.ok) {
      const errorData = await response.json();
      useToast().add({
        title: 'Error',
        description: errorData.message || 'Failed to invite user',
        color: 'error',
      });
      return;
    }

    useToast().add({
      title: 'Success',
      description: `Invitation sent to ${newUser.value.email}`,
      color: 'success',
    });

    emit('user-invited');
    handleClose();
  } catch (error) {
    console.error('Error inviting user:', error);
    useToast().add({
      title: 'Error',
      description: 'Network error while inviting user',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Open modal when component is mounted
onMounted(async () => {
  isModalOpen.value = true;
  // Fetch companies for the dropdown
  await companiesStore.fetchCompanies(true); // raw=true to get all companies
});

// Watch for modal close
watch(isModalOpen, (newValue) => {
  if (!newValue) {
    emit('close');
  }
});
</script>
