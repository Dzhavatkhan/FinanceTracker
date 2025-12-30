<template>
  <section class="firstPage w-screen h-screen flex justify-center items-center px-4">
    <div class="wrapper Roboto flex flex-col items-center gap-8 md:gap-16 lg:gap-[100px]">
      <h2 class="font-bold text-3xl sm:text-4xl md:text-5xl lg:text-[48px] text-[#2D3436] text-center">
        <span class="text-[#137CF9]">Sova</span> Tracker
      </h2>

      <div class="actions_btn flex flex-col items-center gap-6 md:gap-8 lg:gap-[43px] w-full max-w-md lg:max-w-none">
        <button @click="toAuth()"
          class="bg-[#101010] hover:scale-105 lg:hover:scale-110 duration-150 cursor-pointer shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-lg w-full lg:w-[491px] h-12 md:h-14 lg:h-[61px] text-white text-lg md:text-xl lg:text-[24px] font-semibold">
          Войти
        </button>

        <span class="text-[#8A8DA6] text-sm md:text-[14px]">-или-</span>

        <button @click="toReg()"
          class="border hover:scale-105 lg:hover:scale-110 duration-150 border-[#101010] bg-transparent cursor-pointer rounded-lg w-full lg:w-[491px] h-12 md:h-14 lg:h-[61px] text-[#101010] text-lg md:text-xl lg:text-[24px] font-semibold">
          Зарегистрироваться
        </button>
      </div>
    </div>

    <span class="text-[#8A8DA6] text-xs md:text-[12px] absolute bottom-5">by sova_v_kosmose</span>
  </section>
</template>

<script setup>


function toAuth(){
  window.location.href = "/authorization";
}
function toReg(){
  window.location.href = "/registration";
}

</script>

<style scoped>
.firstPage {
  background-color: #E1E3F0;
  background-image: url("../../../../public/img/Home/finance-main-bg.svg");
  background-size: cover;
  background-position: center;
}
</style>