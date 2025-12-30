<template>
    <div class="w-screen min-h-screen bg-[#E1E3F0] flex justify-center items-center p-4">
        <div
            class="bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] w-full max-w-[500px] sm:max-w-[600px] md:max-w-[665px] py-6 px-4 sm:py-8 sm:px-8 md:pt-11 md:px-[60px] md:pb-[42px] rounded-xl">
            <form class="w-full flex flex-col gap-4 sm:gap-6 md:gap-8 items-center">
                <h2 class="font-bold text-2xl sm:text-3xl md:text-4xl lg:text-[40px] text-[#2D3436] text-center">
                    Авторизация
                </h2>

                <div class="form_fields flex flex-col w-full gap-3 sm:gap-4 md:gap-5">
                    <div class="field_item flex flex-col gap-2">
                        <label class="text-base sm:text-lg md:text-xl lg:text-[22px] Roboto text-[#36373E] w-full"
                            for="login">Логин</label>
                        <input id="login" placeholder="Ваш логин"
                            class="w-full h-10 sm:h-11 md:h-12 border border-[#DDDDDD] rounded-lg outline-none px-3 sm:px-4 text-sm sm:text-base focus:border-[#137CF9] transition-colors"
                            type="text">
                    </div>

                    <div class="field_item flex flex-col gap-2">
                        <label class="text-base sm:text-lg md:text-xl lg:text-[22px] Roboto text-[#36373E] w-full"
                            for="password">Пароль</label>
                        <input id="password" placeholder="Ваш пароль"
                            class="w-full h-10 sm:h-11 md:h-12 border border-[#DDDDDD] rounded-lg outline-none px-3 sm:px-4 text-sm sm:text-base focus:border-[#137CF9] transition-colors"
                            type="password">
                    </div>
                </div>

                <div class="btn-group w-full mt-2 sm:mt-4">
                    <button type="submit"
                        class="w-full bg-[#101010] cursor-pointer text-white py-3 sm:py-3 md:py-4 rounded-lg text-base sm:text-lg md:text-xl font-semibold hover:bg-gray-800 active:scale-95 transition-all duration-200">
                        Войти
                    </button>

                    <div class="text-center mt-3 sm:mt-4">
                        <span class="text-gray-600 text-xs sm:text-sm md:text-base">
                            У меня нет аккаунта
                            <a href="/registration"
                                class="text-[#137CF9] hover:text-blue-700 font-semibold underline transition-colors">
                                Зарегистрироваться
                            </a>
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
</script>

<style scoped>
</style>