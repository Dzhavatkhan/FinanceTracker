<template>
    <div class="w-screen min-h-screen bg-[#E1E3F0] flex justify-center items-center p-4">
        <div
            class="bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] w-full max-w-[665px] min-h-[839px] py-6 px-4 sm:py-8 sm:px-6 md:pt-11 md:px-[60px] md:pb-[42px] rounded-xl">
            <form class="w-full h-full flex flex-col gap-6 sm:gap-8 md:gap-[45px] items-center"
                @submit.prevent="submitForm">
                <h2 class="font-bold text-2xl sm:text-3xl md:text-4xl lg:text-[48px] text-[#2D3436] text-center">
                    Регистрация
                </h2>

                <div class="form_fields flex flex-col w-full gap-4 sm:gap-6 md:gap-[15px]">
                    <!-- Поля формы -->
                    <div class="field_item flex flex-col gap-2">
                        <label class="text-lg sm:text-xl md:text-2xl lg:text-[24px] Roboto text-[#36373E] w-full"
                            for="login">Логин</label>
                        <input id="login" placeholder="Ваш логин"
                            class="w-full h-10 sm:h-12 md:h-[43px] border border-[#DDDDDD] rounded-lg outline-none px-3 sm:px-4 md:px-[15px] text-sm sm:text-base focus:border-[#137CF9] transition-colors"
                            type="text" v-model="form.login">
                    </div>

                    <div class="field_item flex flex-col gap-2">
                        <label class="text-lg sm:text-xl md:text-2xl lg:text-[24px] Roboto text-[#36373E] w-full"
                            for="email">Эл. почта</label>
                        <input id="email" placeholder="Ваша эл. почта"
                            class="w-full h-10 sm:h-12 md:h-[43px] border border-[#DDDDDD] rounded-lg outline-none px-3 sm:px-4 md:px-[15px] text-sm sm:text-base focus:border-[#137CF9] transition-colors"
                            type="email" v-model="form.email">
                    </div>

                    <div class="field_item flex flex-col gap-2">
                        <label class="text-lg sm:text-xl md:text-2xl lg:text-[24px] Roboto text-[#36373E] w-full"
                            for="password">Пароль</label>
                        <input id="password" placeholder="Ваш пароль"
                            class="w-full h-10 sm:h-12 md:h-[43px] border border-[#DDDDDD] rounded-lg outline-none px-3 sm:px-4 md:px-[15px] text-sm sm:text-base focus:border-[#137CF9] transition-colors"
                            type="password" v-model="form.password">
                    </div>

                    <div class="field_item flex flex-col gap-2">
                        <label class="text-lg sm:text-xl md:text-2xl lg:text-[24px] Roboto text-[#36373E] w-full"
                            for="confirmPassword">Подтверждение пароля</label>
                        <input id="confirmPassword" placeholder="Подтвердите Ваш пароль"
                            class="w-full h-10 sm:h-12 md:h-[43px] border border-[#DDDDDD] rounded-lg outline-none px-3 sm:px-4 md:px-[15px] text-sm sm:text-base focus:border-[#137CF9] transition-colors"
                            type="password" v-model="form.confirmPassword">
                    </div>

                    <!-- Капча -->
                    <div class="captcha-container w-full mt-2">
                        <YandexSmartCaptcha ref="yaCaptcha" :siteKey="YANDEX_CLIENT_KEY" @onSuccess="onCaptchaSuccess"
                            @onTokenExpired="onCaptchaExpired" />
                    </div>

                    <!-- Чекбокс согласия -->
                    <div class="consent-section w-full mt-4 p-4 sm:p-6 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <div class="relative mt-1">
                                <input type="checkbox" v-model="consentGiven" class="absolute opacity-0 w-0 h-0">
                                <div class="w-5 h-5 sm:w-6 sm:h-6 border-2 border-gray-300 rounded flex items-center justify-center transition-all duration-200 group-hover:border-[#137CF9]"
                                    :class="consentGiven ? 'bg-[#137CF9] border-[#137CF9]' : 'bg-white'">
                                    <svg v-if="consentGiven" class="w-3 h-3 sm:w-4 sm:h-4 text-white" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <span class="text-sm sm:text-base text-gray-700 leading-relaxed">
                                    Я соглашаюсь с
                                    <a href="/privacy-policy" target="_blank"
                                        class="text-[#137CF9] hover:text-blue-700 underline transition-colors">
                                        политикой обработки персональных данных
                                    </a>
                                    и принимаю
                                    <a href="/terms" target="_blank"
                                        class="text-[#137CF9] hover:text-blue-700 underline transition-colors">
                                        пользовательское соглашение
                                    </a>
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Кнопка регистрации -->
                <div class="btn-group w-full mt-4">
                    <button type="submit" :disabled="!canSubmit"
                        class="w-full bg-[#101010] cursor-pointer text-white py-3 sm:py-4 rounded-lg text-lg sm:text-xl font-semibold disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-800 active:scale-95 transition-all duration-200">
                        Зарегистрироваться
                    </button>

                    <div class="text-center mt-4">
                        <span class="text-gray-600 text-sm sm:text-base">
                            Уже есть аккаунт?
                            <a href="/authorization"
                                class="text-[#137CF9] hover:text-blue-700 font-semibold underline transition-colors">
                                Войти
                            </a>
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, reactive } from 'vue';
import { YandexSmartCaptcha } from '@gladesinger/vue3-yandex-smartcaptcha';

const YANDEX_CLIENT_KEY = 'ysc1_mWwJfW5KYfX8aJCarrfGGbWySlatCeNCM0B0xxHv9ca13391';

const yaCaptcha = ref(null);
const captchaToken = ref(null);
const consentGiven = ref(false);

const form = reactive({
    login: '',
    email: '',
    password: '',
    confirmPassword: ''
});

const canSubmit = computed(() => {
    return consentGiven.value &&
        captchaToken.value &&
        form.login &&
        form.email &&
        form.password &&
        form.confirmPassword;
});

const onCaptchaSuccess = (token) => {
    captchaToken.value = token;
};

const onCaptchaExpired = () => {
    captchaToken.value = null;
    yaCaptcha.value?.reset();
};

const submitForm = async () => {
    if (!canSubmit.value) return;

    // Ваша логика отправки формы
    console.log('Форма отправлена:', { ...form, captchaToken: captchaToken.value });
};
</script>

<style scoped>
/* Стили для капчи */
.smart-captcha {
    width: 100% !important;

}



/* Плавная анимация для чекбокса */
.consent-section {
    transition: all 0.3s ease;
}

.consent-section:hover {
    background-color: #f8fafc;
    border-color: #cbd5e1;
}
</style>