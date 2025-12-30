<template>
    <div class="w-full h-full flex flex-col lg:flex-row rounded-[30px] xl:rounded-[35px] bg-white Roboto">
        <!-- Основной контент -->
        <div class="content w-full lg:w-[600px] xl:w-[850px] pt-6 md:pt-8 lg:pt-10 xl:pt-[61px] px-4 sm:px-6 md:px-8 lg:pl-12 lg:pr-8 xl:pl-[63px] xl:pr-[60px] flex flex-col">
            <div class="graphic w-full flex flex-col">
                <div class="graphic-header w-full flex flex-col gap-3 md:gap-4">
                    <div class="graphic-header-part1 flex w-full justify-between items-center">
                        <h2 class="Roboto text-2xl sm:text-3xl md:text-4xl lg:text-[28px] xl:text-[36px] font-semibold">Счета</h2>
                        <button
                            class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 lg:w-14 lg:h-14 xl:w-[72px] xl:h-[70px] outline-none cursor-pointer shadow-[0_1px_4px_0_rgb(0_0_0/0.3)] rounded-full flex justify-center items-center">
                            <img src="@public/img/Layouts/Dashboard/plus.svg" alt="" class="w-6 sm:w-7 md:w-8 lg:w-7 xl:w-auto">
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="w-full h-full pt-[37px] flex flex-col gap-[27px]">
                <div class="general-balance Roboto w-[724px] h-[75px] pr-[9px] pl-[12px] flex items-center justify-between bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px]">
                    <div class="flex flex-col">
                        <span class="text-[#7D7D7D] text-[12px]">Общий баланс</span>
                        <span class="text-[20px]">
                            125 000 ₽
                        </span>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-[#7D7D7D] text-[12px]">Активных счетов</span>
                        <span class="text-[16px]">
                            4 счёта
                        </span>                        
                    </div>
                </div>
                <data class="w-[724px] h-[121px] bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px]">

                </data>



            </div>
            
            <div class="last-operation w-full flex flex-col gap-4 md:gap-6 lg:gap-6 xl:gap-[23px] mt-6 md:mt-8 lg:mt-8 xl:mt-0">
                <div class="last-operation-header flex justify-between items-center w-full h-10 md:h-12 lg:h-12 xl:h-[41px]">
                    <h3 class="last-operation-title text-xl md:text-2xl lg:text-xl xl:text-[24px] font-semibold">
                        Сегодня
                    </h3>
                    <span class="text-[#7D7D7D] text-lg md:text-xl lg:text-lg xl:text-[20px]">
                        834,00
                    </span>
                </div>
                <div class="last-operation-content flex flex-col gap-4 md:gap-5 lg:gap-4 xl:gap-[30px] w-full h-full">
                    <div class="operation h-20 md:h-24 lg:h-24 xl:h-[100px] flex justify-between items-center">
                        <div class="operation_wrapper flex items-center gap-4 md:gap-5 lg:gap-4 xl:gap-8">
                            <img src="@public/img/Layouts/Dashboard/magnit.jpeg" alt=""
                                class="operation-img object-cover w-12 h-12 md:w-14 md:h-14 lg:w-12 lg:h-12 xl:w-[100px] xl:h-[100px] rounded-full">
                            <div class="info flex flex-col gap-2 md:gap-3 lg:gap-2 xl:gap-[23px]">
                                <h4 class="text-lg md:text-xl lg:text-lg xl:text-[24px] font-semibold">Магнит</h4>
                                <div class="bread text-[#7D7D7D] text-xs md:text-sm lg:text-xs xl:text-[16px] flex items-center gap-1 md:gap-2 lg:gap-2 xl:gap-[5px]">
                                    <span>12:06</span>
                                    <span>*</span>
                                    <span>Т-Банк</span>
                                </div>
                            </div>
                        </div>
                        <div class="price flex font-semibold text-base md:text-lg lg:text-base xl:text-lg h-full text-center items-center">
                            -278,00
                        </div>
                    </div>
                    <div class="operation h-20 md:h-24 lg:h-24 xl:h-[100px] flex justify-between items-center">
                        <div class="operation_wrapper flex items-center gap-4 md:gap-5 lg:gap-4 xl:gap-8">
                            <img src="@public/img/Layouts/Dashboard/magnit.jpeg" alt=""
                                class="operation-img object-cover w-12 h-12 md:w-14 md:h-14 lg:w-12 lg:h-12 xl:w-[100px] xl:h-[100px] rounded-full">
                            <div class="info flex flex-col gap-2 md:gap-3 lg:gap-2 xl:gap-[23px]">
                                <h4 class="text-lg md:text-xl lg:text-lg xl:text-[24px] font-semibold">Магнит</h4>
                                <div class="bread text-[#7D7D7D] text-xs md:text-sm lg:text-xs xl:text-[16px] flex items-center gap-1 md:gap-2 lg:gap-2 xl:gap-[5px]">
                                    <span>12:06</span>
                                    <span>*</span>
                                    <span>Т-Банк</span>
                                </div>
                            </div>
                        </div>
                        <div class="price flex font-semibold text-base md:text-lg lg:text-base xl:text-lg h-full text-center items-center">
                            -278,00
                        </div>
                    </div>
                    <div class="operation h-20 md:h-24 lg:h-24 xl:h-[100px] flex justify-between items-center">
                        <div class="operation_wrapper flex items-center gap-4 md:gap-5 lg:gap-4 xl:gap-8">
                            <img src="@public/img/Layouts/Dashboard/magnit.jpeg" alt=""
                                class="operation-img object-cover w-12 h-12 md:w-14 md:h-14 lg:w-12 lg:h-12 xl:w-[100px] xl:h-[100px] rounded-full">
                            <div class="info flex flex-col gap-2 md:gap-3 lg:gap-2 xl:gap-[23px]">
                                <h4 class="text-lg md:text-xl lg:text-lg xl:text-[24px] font-semibold">Магнит</h4>
                                <div class="bread text-[#7D7D7D] text-xs md:text-sm lg:text-xs xl:text-[16px] flex items-center gap-1 md:gap-2 lg:gap-2 xl:gap-[5px]">
                                    <span>12:06</span>
                                    <span>*</span>
                                    <span>Т-Банк</span>
                                </div>
                            </div>
                        </div>
                        <div class="price flex font-semibold text-base md:text-lg lg:text-base xl:text-lg h-full text-center items-center">
                            -278,00
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Боковая панель -->
        <div class="aside rounded-t-[30px] lg:rounded-r-[30px] lg:rounded-tl-none xl:rounded-r-[35px] xl:rounded-tl-none pt-6 md:pt-8 lg:pt-10 xl:pt-[62px] flex flex-col gap-6 md:gap-8 lg:gap-8 xl:gap-[63px] px-4 sm:px-6 md:px-8 lg:pl-10 lg:pr-8 xl:pl-[49px] w-full lg:w-[400px] xl:w-[586px] bg-[#FAFAFC] mt-6 md:mt-8 lg:mt-0">
            <div class="aside-content h-full w-full flex flex-col justify-between">
                <div class="filter-list w-full lg:w-[320px] xl:w-[424px] flex flex-col gap-[30px] md:gap-5 lg:gap-4 xl:gap-5">
                    <div class="filter-item px-[14px] h-[47px] w-full  Roboto flex items-center justify-between bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px] text-[16px] text-[#7D7D7D] hover:shadow-[0_4px_12px_0_rgb(16_16_16/0.2)] duration-200 cursor-pointer">
                        <span class="filter-name">Месяц</span>
                        <img class="w-[30px] h-[30px]" src="@public/img/Operation/more.svg" alt="">
                    </div>
                    <div class="filter-item px-[14px] h-[47px] w-full  Roboto flex items-center justify-between bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px] text-[16px] text-[#7D7D7D] hover:shadow-[0_4px_12px_0_rgb(16_16_16/0.2)] duration-200 cursor-pointer">
                        <span class="filter-name">Счет</span>
                        <img class="w-[30px] h-[30px]" src="@public/img/Operation/more.svg" alt="">
                    </div>
                    <div class="filter-item px-[14px] h-[47px] w-full  Roboto flex items-center justify-between bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px] text-[16px] text-[#7D7D7D] hover:shadow-[0_4px_12px_0_rgb(16_16_16/0.2)] duration-200 cursor-pointer">
                        <span class="filter-name">Фильтр</span>
                        <img class="w-[30px] h-[30px]" src="@public/img/Operation/plus.svg" alt="">
                    </div>
                    <div class="filter-item px-[14px] h-[47px] w-full  Roboto flex items-center justify-between bg-white shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px] text-[16px] text-[#7D7D7D] hover:shadow-[0_4px_12px_0_rgb(16_16_16/0.2)] duration-200 cursor-pointer">
                        <span class="filter-name">Без переводов</span>
                        <img class="w-[30px] h-[30px]" src="@public/img/Operation/more.svg" alt="">
                    </div> 
                    <div class="filter-item px-[14px] h-[47px] w-full  Roboto flex items-center justify-between bg-[#101010] shadow-[0_4px_12px_0_rgb(74_96_255/0.2)] rounded-[12px] text-[16px] text-white cursor-pointer">
                        <span class="filter-name">Скачать отчет</span>
                        <img class="w-[30px] h-[30px]" src="@public/img/Operation/download.svg" alt="">
                    </div>                                                                                 
                </div>
                <div class="bySova w-full items-end flex justify-center text-sm md:text-base lg:text-sm xl:text-[20px] text-[#9CA5A9] mb-[51px]">
                    <span>by sova_v_kosmose</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

const chartRef = ref(null);
const spent = ref(null)
const limit = ref(null)

spent.value = 2000;
limit.value = 5000;

const getPercentage = () => {
    const calculated = (spent.value / limit.value) * 100
    return Math.min(Math.round(calculated), 100)
}

onMounted(() => {
  const ctx = chartRef.value.getContext('2d');
  new Chart(ctx, {
    type: 'doughnut', // Тип диаграммы — «кольцевая»
    cutoutPercentage: 1,
    data: {
      labels: ['Перевод 12019', 'Перевод 12019', 'Перевод 12019', 'Перевод 12019', 'Перевод 12019'],
      datasets: [
        {
          data: [891, 809, 799, 841, 221], // Ваши значения из диаграммы
          backgroundColor: [
            '#F91155', '#3B8680', '#37B692', '#9CA5A9', '#137CF9' // Цвета сегментов
          ],
          borderWidth: 2,
          borderColor: 'white',
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'right', // Легенда справа
        },
      },
    },
  });
});
</script>


<style scoped>
.last-operation-header {
    background: url(../../../public/img/Layouts/Dashboard/lane.svg) no-repeat 50% 100%;
    background-size: contain;
}

/* Адаптивные стили для линии */
@media (max-width: 768px) {
    .last-operation-header {
        background-size: 100% 2px;
        padding-bottom: 6px;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .last-operation-header {
        background-size: 100% auto;
        padding-bottom: 8px;
    }
}

@media (min-width: 1025px) and (max-width: 1279px) {
    .last-operation-header {
        background-size: 100% auto;
        padding-bottom: 8px;
    }
}

/* Сохраняем оригинальные стили для десктопа */
@media (min-width: 1280px) {
    .last-operation-header {
        background-size: contain;
        padding-bottom: 0;
    }
}

.chart-container {
    background: #FFFFFF;
    border-radius: 12px;
    padding: 16px;
    padding-left: 0;
    width: 100%;
}

.chart-wrapper {
    position: relative;
    height: 180px;
    width: 100%;
}

/* Адаптивная высота диаграммы для разных устройств */
@media (max-width: 640px) {
    .chart-container {
        padding: 12px;
        padding-left: 0;
    }
    
    .chart-wrapper {
        height: 160px;
    }
}

@media (min-width: 641px) and (max-width: 768px) {
    .chart-wrapper {
        height: 180px;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .chart-container {
        padding: 16px;
        padding-left: 0;
    }
    
    .chart-wrapper {
        height: 180px;
    }
}

@media (min-width: 1025px) and (max-width: 1279px) {
    .chart-container {
        padding: 18px;
        padding-left: 0;
    }
    
    .chart-wrapper {
        height: 180px;
    }
}

/* Сохраняем оригинальные стили для полноценного десктопа */
@media (min-width: 1280px) {
    .chart-container {
        padding: 24px;
        padding-left: 0;
    }
    
    .chart-wrapper {
        height: 200px;
    }
}
</style>