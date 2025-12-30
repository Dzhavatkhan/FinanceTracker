<template>
  <div class="min-h-screen bg-[#E1E3F0] py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <!-- Заголовок -->
      <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#2D3436]">Профиль</h1>
        <p class="text-gray-600 mt-2">Управление вашими персональными данными</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Левая колонка - Аватар -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-xl shadow-[0_4px_12px_0_rgb(74_96_255/0.1)] p-6">
            <!-- Аватар -->
            <div 
              class="relative group cursor-pointer"
              @drop="handleDrop"
              @dragover="handleDragOver"
              @dragenter="handleDragEnter"
              @dragleave="handleDragLeave"
            >
              <div 
                class="w-32 h-32 mx-auto rounded-full border-4 border-gray-200 overflow-hidden transition-all duration-300"
                :class="{
                  'border-[#137CF9] border-dashed bg-gray-50': isDragOver,
                  'border-gray-200': !isDragOver
                }"
              >
                <img 
                  v-if="avatarPreview" 
                  :src="avatarPreview" 
                  alt="Аватар"
                  class="w-full h-full object-cover"
                >
                <div v-else class="w-full h-full bg-gray-100 flex items-center justify-center">
                  <span class="text-4xl text-gray-400">{{ userInitials }}</span>
                </div>
              </div>
              
              <!-- Overlay при наведении -->
              <div class="absolute inset-0 bg-black bg-opacity-50 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                <span class="text-white text-sm font-medium">Сменить фото</span>
              </div>
            </div>

            <!-- Информация о загрузке -->
            <div class="mt-4 text-center">
              <p class="text-sm text-gray-600 mb-3">Перетащите изображение или</p>
              
              <label for="avatar-upload" class="cursor-pointer">
                <span class="inline-block bg-[#137CF9] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-200">
                  Выбрать файл
                </span>
                <input 
                  id="avatar-upload"
                  type="file" 
                  accept="image/*"
                  class="hidden"
                  @change="handleFileSelect"
                >
              </label>

              <p class="text-xs text-gray-500 mt-2">PNG, JPG до 5MB</p>
            </div>

            <!-- Статистика -->
            <div class="mt-6 pt-6 border-t border-gray-200">
              <div class="space-y-3">
                <div class="flex justify-between">
                  <span class="text-gray-600">Дата регистрации</span>
                  <span class="font-medium">{{ formatDate(user.createdAt) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Всего операций</span>
                  <span class="font-medium">{{ user.stats.transactions }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Целей достигнуто</span>
                  <span class="font-medium">{{ user.stats.completedGoals }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Правая колонка - Форма данных -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-xl shadow-[0_4px_12px_0_rgb(74_96_255/0.1)] p-6">
            <h2 class="text-xl font-semibold text-[#2D3436] mb-6">Личные данные</h2>

            <form class="space-y-6">
              <!-- Имя и Фамилия -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Имя</label>
                  <input 
                    type="text" 
                    v-model="formData.firstName"
                    class="w-full h-12 border border-gray-300 rounded-lg px-4 focus:border-[#137CF9] focus:ring-1 focus:ring-[#137CF9] outline-none transition-colors"
                    placeholder="Введите ваше имя"
                  >
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Фамилия</label>
                  <input 
                    type="text" 
                    v-model="formData.lastName"
                    class="w-full h-12 border border-gray-300 rounded-lg px-4 focus:border-[#137CF9] focus:ring-1 focus:ring-[#137CF9] outline-none transition-colors"
                    placeholder="Введите вашу фамилию"
                  >
                </div>
              </div>

              <!-- Email -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Эл. почта</label>
                <input 
                  type="email" 
                  v-model="formData.email"
                  class="w-full h-12 border border-gray-300 rounded-lg px-4 focus:border-[#137CF9] focus:ring-1 focus:ring-[#137CF9] outline-none transition-colors"
                  placeholder="your@email.com"
                >
              </div>

              <!-- Телефон -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Телефон</label>
                <input 
                  type="tel" 
                  v-model="formData.phone"
                  class="w-full h-12 border border-gray-300 rounded-lg px-4 focus:border-[#137CF9] focus:ring-1 focus:ring-[#137CF9] outline-none transition-colors"
                  placeholder="+7 (XXX) XXX-XX-XX"
                >
              </div>

              <!-- О себе -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">О себе</label>
                <textarea 
                  v-model="formData.bio"
                  rows="4"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-[#137CF9] focus:ring-1 focus:ring-[#137CF9] outline-none transition-colors resize-none"
                  placeholder="Расскажите немного о себе..."
                ></textarea>
              </div>

              <!-- Уведомления -->
              <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-[#2D3436] mb-4">Уведомления</h3>
                <div class="space-y-3">
                  <label class="flex items-center">
                    <input type="checkbox" v-model="formData.notifications.email" class="rounded border-gray-300 text-[#137CF9] focus:ring-[#137CF9]">
                    <span class="ml-3 text-gray-700">Эл. почта уведомления</span>
                  </label>
                  <label class="flex items-center">
                    <input type="checkbox" v-model="formData.notifications.push" class="rounded border-gray-300 text-[#137CF9] focus:ring-[#137CF9]">
                    <span class="ml-3 text-gray-700">Push-уведомления</span>
                  </label>
                  <label class="flex items-center">
                    <input type="checkbox" v-model="formData.notifications.weeklyReport" class="rounded border-gray-300 text-[#137CF9] focus:ring-[#137CF9]">
                    <span class="ml-3 text-gray-700">Еженедельный отчет</span>
                  </label>
                </div>
              </div>

              <!-- Кнопки действий -->
              <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200">
                <button 
                  type="button"
                  @click="saveProfile"
                  class="flex-1 bg-[#101010] text-white py-3 px-6 rounded-lg font-semibold hover:bg-gray-800 transition-colors duration-200"
                >
                  Сохранить изменения
                </button>
                <button 
                  type="button"
                  @click="resetForm"
                  class="flex-1 border border-gray-300 text-gray-700 py-3 px-6 rounded-lg font-semibold hover:bg-gray-50 transition-colors duration-200"
                >
                  Отмена
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, reactive } from 'vue'

// Состояние drag & drop
const isDragOver = ref(false)

// Данные пользователя
const user = reactive({
  firstName: 'Иван',
  lastName: 'Иванов',
  email: 'ivan@example.com',
  phone: '+7 (912) 345-67-89',
  bio: 'Люблю управлять своими финансами и достигать целей!',
  createdAt: new Date('2024-01-15'),
  stats: {
    transactions: 147,
    completedGoals: 8
  }
})

// Форма для редактирования
const formData = reactive({ ...user })
formData.notifications = {
  email: true,
  push: true,
  weeklyReport: false
}

// Аватар
const avatarPreview = ref(null)

// Вычисляемые свойства
const userInitials = computed(() => {
  return `${formData.firstName?.[0] || ''}${formData.lastName?.[0] || ''}`.toUpperCase()
})

// Методы drag & drop
const handleDragOver = (e) => {
  e.preventDefault()
  isDragOver.value = true
}

const handleDragEnter = (e) => {
  e.preventDefault()
  isDragOver.value = true
}

const handleDragLeave = (e) => {
  e.preventDefault()
  isDragOver.value = false
}

const handleDrop = (e) => {
  e.preventDefault()
  isDragOver.value = false
  
  const files = e.dataTransfer.files
  if (files.length > 0) {
    processImage(files[0])
  }
}

const handleFileSelect = (e) => {
  const file = e.target.files[0]
  if (file) {
    processImage(file)
  }
}

const processImage = (file) => {
  // Проверка типа файла
  if (!file.type.startsWith('image/')) {
    alert('Пожалуйста, выберите изображение')
    return
  }

  // Проверка размера (5MB)
  if (file.size > 5 * 1024 * 1024) {
    alert('Размер файла не должен превышать 5MB')
    return
  }

  // Создание preview
  const reader = new FileReader()
  reader.onload = (e) => {
    avatarPreview.value = e.target.result
    // Здесь можно отправить файл на сервер
    console.log('Аватар загружен:', file)
  }
  reader.readAsDataURL(file)
}

// Методы формы
const saveProfile = () => {
  console.log('Сохранение данных:', formData)
  // Здесь будет запрос к API
  alert('Данные успешно сохранены!')
}

const resetForm = () => {
  Object.assign(formData, user)
  formData.notifications = {
    email: true,
    push: true,
    weeklyReport: false
  }
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
}
</script>

<style scoped>
/* Дополнительные стили для плавных переходов */
.border-dashed {
  border-style: dashed;
}
</style>