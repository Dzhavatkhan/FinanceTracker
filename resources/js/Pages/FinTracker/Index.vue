<template>
<section class="w-screen min-h-screen bg-[#101010] flex flex-col lg:flex-row gap-6 lg:gap-[72px] justify-between py-4 lg:py-[39px] px-4 sm:px-6 lg:px-[60px] xl:px-[100px]">
    <!-- Мобильная шапка -->
    <div class="lg:hidden flex items-center justify-between w-full py-4">
        <div class="user_info_mobile flex items-center gap-4">
            <img class="w-12 h-12 rounded-full" src="" alt="">
            <div class="flex flex-col">
                <span class="Roboto text-lg text-white font-semibold">User's name</span>
                <span class="Roboto text-sm text-[#7D7D7D]">user@gmail.com</span>
            </div>
        </div>
        <button @click="toggleMobileMenu" class="menu-toggle p-2">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="!isMobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Боковая панель -->
    <div class="aside flex flex-col gap-8 lg:gap-20 xl:gap-[106px] pt-0 lg:pt-6 xl:pt-8 w-full lg:w-auto">
        <!-- Десктопная информация пользователя -->
        <div class="user_info hidden lg:flex flex-col gap-3 xl:gap-[15px]">
            <img class="w-16 h-16 lg:w-20 lg:h-20 xl:w-[100px] xl:h-[100px] rounded-full" src="" alt="">
            <span class="Roboto text-2xl lg:text-[28px] xl:text-[36px] text-white font-semibold">User's name</span>
            <span class="Roboto text-base lg:text-[18px] xl:text-[20px] text-[#7D7D7D] font-semibold">user@gmail.com</span>            
        </div>
        
        <!-- Мобильное меню -->
        <div class="mobile-menu lg:hidden overflow-hidden transition-all duration-300 ease-in-out"
             :class="isMobileMenuOpen ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0'">
            <div class="tracker-panel flex flex-col gap-6 text-lg font-semibold text-[#7D7D7D] py-4">
                <span @click="choseTab('dashboard')" 
                      :class="activeTab == 'dashboard' ? 'text-[#F2F2F2] cursor-pointer py-2 px-4 rounded-lg bg-[#1a1a1a]' : 'cursor-pointer py-2 px-4 rounded-lg hover:bg-[#1a1a1a] transition-colors'">
                    Dashboard
                </span>
                <span @click="choseTab('operation')" 
                      :class="activeTab == 'operation' ? 'text-[#F2F2F2] cursor-pointer py-2 px-4 rounded-lg bg-[#1a1a1a]' : 'cursor-pointer py-2 px-4 rounded-lg hover:bg-[#1a1a1a] transition-colors'">
                    Операции
                </span>
                <span @click="choseTab('accounts')" 
                      :class="activeTab == 'accounts' ? 'text-[#F2F2F2] cursor-pointer py-2 px-4 rounded-lg bg-[#1a1a1a]' : 'cursor-pointer py-2 px-4 rounded-lg hover:bg-[#1a1a1a] transition-colors'">
                    Счета
                </span>
                <span @click="choseTab('analytics')" 
                      :class="activeTab == 'analytics' ? 'text-[#F2F2F2] cursor-pointer py-2 px-4 rounded-lg bg-[#1a1a1a]' : 'cursor-pointer py-2 px-4 rounded-lg hover:bg-[#1a1a1a] transition-colors'">
                    Аналитика
                </span>
                <span @click="choseTab('recurring')" 
                      :class="activeTab == 'recurring' ? 'text-[#F2F2F2] cursor-pointer py-2 px-4 rounded-lg bg-[#1a1a1a]' : 'cursor-pointer py-2 px-4 rounded-lg hover:bg-[#1a1a1a] transition-colors'">
                    Платежи
                </span>
                <span @click="choseTab('goals')" 
                      :class="activeTab == 'goals' ? 'text-[#F2F2F2] cursor-pointer py-2 px-4 rounded-lg bg-[#1a1a1a]' : 'cursor-pointer py-2 px-4 rounded-lg hover:bg-[#1a1a1a] transition-colors'">
                    Цели
                </span>
            </div>
        </div>

        <!-- Десктопное меню -->
        <div class="tracker-panel hidden lg:flex flex-col gap-6 xl:gap-[30px] text-xl lg:text-[22px] xl:text-[24px] font-semibold text-[#7D7D7D]">
            <span @click="choseTab('dashboard')" 
                  :class="activeTab == 'dashboard' ? 'text-[#F2F2F2] cursor-pointer transition-colors' : 'cursor-pointer hover:text-[#F2F2F2] transition-colors'">
                Dashboard
            </span>
            <span @click="choseTab('operation')" 
                  :class="activeTab == 'operation' ? 'text-[#F2F2F2] cursor-pointer transition-colors' : 'cursor-pointer hover:text-[#F2F2F2] transition-colors'">
                Операции
            </span>
            <span @click="choseTab('accounts')" 
                  :class="activeTab == 'accounts' ? 'text-[#F2F2F2] cursor-pointer transition-colors' : 'cursor-pointer hover:text-[#F2F2F2] transition-colors'">
                Счета
            </span>
            <span @click="choseTab('analytics')" 
                  :class="activeTab == 'analytics' ? 'text-[#F2F2F2] cursor-pointer transition-colors' : 'cursor-pointer hover:text-[#F2F2F2] transition-colors'">
                Аналитика
            </span>
            <span @click="choseTab('recurring')" 
                  :class="activeTab == 'recurring' ? 'text-[#F2F2F2] cursor-pointer transition-colors' : 'cursor-pointer hover:text-[#F2F2F2] transition-colors'">
                Платежи
            </span>
            <span @click="choseTab('goals')" 
                  :class="activeTab == 'goals' ? 'text-[#F2F2F2] cursor-pointer transition-colors' : 'cursor-pointer hover:text-[#F2F2F2] transition-colors'">
                Цели
            </span>
        </div>
    </div>
    
    <!-- Основной контент -->
    <div class="flex-1 min-h-0">
        <Dashboard v-if="activeTab === 'dashboard'"></Dashboard>
        <Operation v-else-if="activeTab === 'operation'"></Operation>
        <Accounts v-else-if="activeTab === 'accounts'"></Accounts>
        
        <!-- Добавьте другие компоненты для разных вкладок -->
        <div v-else class="w-full h-full flex items-center justify-center text-white">
            <div class="text-center">
                <h2 class="text-2xl font-semibold mb-4">{{ getTabTitle(activeTab) }}</h2>
                <p class="text-[#7D7D7D]">Раздел в разработке</p>
            </div>
        </div>
    </div>
</section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import Dashboard from '../../Layouts/Dashboard.vue';
import Operation from '../../Layouts/Operation.vue';
import Accounts from '../../Layouts/Accounts.vue';

let activeTab = ref("dashboard");
let isMobileMenuOpen = ref(false);
let isMobile = ref(false);

function checkScreenSize() {
    isMobile.value = window.innerWidth < 1024;
    // Закрываем мобильное меню при переходе на десктоп
    if (!isMobile.value) {
        isMobileMenuOpen.value = false;
    }
}

function toggleMobileMenu() {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
}

function choseTab(tab) {
    activeTab.value = tab;
    // Закрываем мобильное меню после выбора вкладки
    if (isMobile.value) {
        isMobileMenuOpen.value = false;
    }
}

function getTabTitle(tab) {
    const titles = {
        'dashboard': 'Dashboard',
        'operation': 'Операции',
        'accounts': 'Счета',
        'analytics': 'Аналитика',
        'recurring': 'Платежи',
        'goals': 'Цели'
    };
    return titles[tab] || 'Раздел';
}

// Закрытие меню при клике вне области
function handleClickOutside(event) {
    if (isMobile.value && isMobileMenuOpen.value) {
        const menu = document.querySelector('.mobile-menu');
        const toggleButton = document.querySelector('.menu-toggle');
        
        if (menu && !menu.contains(event.target) && !toggleButton.contains(event.target)) {
            isMobileMenuOpen.value = false;
        }
    }
}

// Закрытие меню при нажатии Escape
function handleEscapeKey(event) {
    if (event.key === 'Escape' && isMobileMenuOpen.value) {
        isMobileMenuOpen.value = false;
    }
}

onMounted(() => {
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    window.removeEventListener('resize', checkScreenSize);
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleEscapeKey);
});
</script>

<style scoped>
/* Сохраняем оригинальные стили для десктопа */
@media (min-width: 1024px) {
    .aside {
        display: flex !important;
    }
    
    .user_info {
        display: flex !important;
    }
    
    .tracker-panel {
        display: flex !important;
    }
}

.mobile-menu {
    background: #1a1a1a;
    border-radius: 12px;
    margin-top: 10px;
    border: 1px solid #2a2a2a;
}

/* Плавная анимация для меню */
.tracker-panel span {
    transition: all 0.2s ease-in-out;
}

/* Анимация для иконки меню */
.menu-toggle {
    transition: transform 0.3s ease;
}

.menu-toggle:hover {
    transform: scale(1.1);
}

/* Затемнение фона при открытом мобильном меню */
.mobile-menu {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
}

/* Улучшаем читаемость на мобильных */
@media (max-width: 1023px) {
    .tracker-panel span {
        padding: 12px 16px;
        margin: 2px 0;
    }
    
    .mobile-menu {
        z-index: 40;
        position: relative;
    }
}

/* Плавные переходы для всего интерфейса */
* {
    transition: color 0.2s ease, background-color 0.2s ease;
}
</style>