<template>
    <div class="w-full h-full flex flex-col lg:flex-row rounded-[30px] xl:rounded-[35px] bg-white Roboto">
        <!-- Основной контент -->
        <div class="content w-full lg:w-[600px] xl:w-[850px] pt-6 md:pt-8 lg:pt-10 xl:pt-[61px] px-4 sm:px-6 md:px-8 lg:pl-12 lg:pr-8 xl:pl-[63px] xl:pr-[60px] flex flex-col">
            <div class="graphic w-full flex flex-col">
                <div class="graphic-header w-full flex flex-col gap-3 md:gap-4">
                    <div class="graphic-header-part1 flex w-full justify-between items-center">
                        <h2 class="Roboto text-2xl sm:text-3xl md:text-4xl lg:text-[28px] xl:text-[36px] font-semibold">Dashboard</h2>
                        <button
                            class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 lg:w-14 lg:h-14 xl:w-[72px] xl:h-[70px] outline-none cursor-pointer shadow-[0_1px_4px_0_rgb(0_0_0/0.3)] rounded-full flex justify-center items-center">
                            <img src="@public/img/Layouts/Dashboard/plus.svg" alt="" class="w-6 sm:w-7 md:w-8 lg:w-7 xl:w-auto">
                        </button>
                    </div>
                    <div class="graphic-header-part2 text-[#7D7D7D] text-sm sm:text-base md:text-[15px] lg:text-[14px] xl:text-[16px] flex justify-start w-full">
                        1 ноября 2024 - 1 ноября 2025
                    </div>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-wrapper">
                    <canvas ref="chartCanvas"></canvas>
                </div>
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
            <h2 class="aside-title font-semibold text-xl md:text-2xl lg:text-2xl xl:text-[32px]">
                Куда уходят деньги?
            </h2>
            <div class="aside-content flex flex-col gap-8 md:gap-12 lg:gap-12 xl:gap-[180px]">
                <div class="progress-list w-full lg:w-[320px] xl:w-[424px] flex flex-col gap-4 md:gap-5 lg:gap-4 xl:gap-5">
                    <div class="progress-item flex flex-col gap-3 md:gap-4 lg:gap-3 xl:gap-[13px] w-full">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-base md:text-lg lg:text-base xl:text-[24px] text-[#7D7D7D] font-roboto">Транспорт</span>
                        </div>
                        <div class="progress flex items-center gap-2 md:gap-3 lg:gap-2 xl:gap-[7px]">
                            <div class="w-full h-2.5 md:h-3 lg:h-2.5 xl:h-3.5 bg-[#EDEFF2] rounded-full overflow-hidden">
                                <div class="h-full bg-[#37B692] rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: getPercentage() + '%' }"></div>
                            </div>
                            <span class="text-sm md:text-base lg:text-sm xl:text-[20px] font-semibold text-[#7D7D7D] font-roboto">{{ getPercentage() }}%</span>
                        </div>
                    </div>
                    <div class="progress-item flex flex-col gap-3 md:gap-4 lg:gap-3 xl:gap-[13px] w-full">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-base md:text-lg lg:text-base xl:text-[24px] text-[#7D7D7D] font-roboto">Транспорт</span>
                        </div>
                        <div class="progress flex items-center gap-2 md:gap-3 lg:gap-2 xl:gap-[7px]">
                            <div class="w-full h-2.5 md:h-3 lg:h-2.5 xl:h-3.5 bg-[#EDEFF2] rounded-full overflow-hidden">
                                <div class="h-full bg-[#37B692] rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: getPercentage() + '%' }"></div>
                            </div>
                            <span class="text-sm md:text-base lg:text-sm xl:text-[20px] font-semibold text-[#7D7D7D] font-roboto">{{ getPercentage() }}%</span>
                        </div>
                    </div>
                    <div class="progress-item flex flex-col gap-3 md:gap-4 lg:gap-3 xl:gap-[13px] w-full">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-base md:text-lg lg:text-base xl:text-[24px] text-[#7D7D7D] font-roboto">Транспорт</span>
                        </div>
                        <div class="progress flex items-center gap-2 md:gap-3 lg:gap-2 xl:gap-[7px]">
                            <div class="w-full h-2.5 md:h-3 lg:h-2.5 xl:h-3.5 bg-[#EDEFF2] rounded-full overflow-hidden">
                                <div class="h-full bg-[#37B692] rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: getPercentage() + '%' }"></div>
                            </div>
                            <span class="text-sm md:text-base lg:text-sm xl:text-[20px] font-semibold text-[#7D7D7D] font-roboto">{{ getPercentage() }}%</span>
                        </div>
                    </div>
                    <div class="progress-item flex flex-col gap-3 md:gap-4 lg:gap-3 xl:gap-[13px] w-full">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-base md:text-lg lg:text-base xl:text-[24px] text-[#7D7D7D] font-roboto">Транспорт</span>
                        </div>
                        <div class="progress flex items-center gap-2 md:gap-3 lg:gap-2 xl:gap-[7px]">
                            <div class="w-full h-2.5 md:h-3 lg:h-2.5 xl:h-3.5 bg-[#EDEFF2] rounded-full overflow-hidden">
                                <div class="h-full bg-[#37B692] rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: getPercentage() + '%' }"></div>
                            </div>
                            <span class="text-sm md:text-base lg:text-sm xl:text-[20px] font-semibold text-[#7D7D7D] font-roboto">{{ getPercentage() }}%</span>
                        </div>
                    </div>
                    <div class="progress-item flex flex-col gap-3 md:gap-4 lg:gap-3 xl:gap-[13px] w-full">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-base md:text-lg lg:text-base xl:text-[24px] text-[#7D7D7D] font-roboto">Транспорт</span>
                        </div>
                        <div class="progress flex items-center gap-2 md:gap-3 lg:gap-2 xl:gap-[7px]">
                            <div class="w-full h-2.5 md:h-3 lg:h-2.5 xl:h-3.5 bg-[#EDEFF2] rounded-full overflow-hidden">
                                <div class="h-full bg-[#37B692] rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: getPercentage() + '%' }"></div>
                            </div>
                            <span class="text-sm md:text-base lg:text-sm xl:text-[20px] font-semibold text-[#7D7D7D] font-roboto">{{ getPercentage() }}%</span>
                        </div>
                    </div>
                </div>
                <div class="bySova w-full items-end flex justify-center text-sm md:text-base lg:text-sm xl:text-[20px] text-[#9CA5A9] py-4 md:py-6 lg:py-6 xl:py-0">
                    by sova_v_kosmose
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue'
import Chart from 'chart.js/auto'

const chartCanvas = ref(null)
const spent = ref(null)
const limit = ref(null)

spent.value = 2000;
limit.value = 5000;

const getPercentage = () => {
    const calculated = (spent.value / limit.value) * 100
    return Math.min(Math.round(calculated), 100)
}

onMounted(async () => {
    await nextTick()
    
    if (!chartCanvas.value) return;

    const ctx = chartCanvas.value.getContext('2d')

    // Данные для 13 месяцев
    const labels = ['11.24', '12.24', '01.25', '02.25', '03.25', '04.25', '05.25', '06.25', '07.25', '08.25', '09.25', '10.25', '11.25']
    const data = [45000, 52000, 48000, 61000, 55000, 67000, 72000, 68000, 75000, 71000, 78000, 82000, 79000]
    const currentMonthIndex = 12

    const backgroundColors = labels.map((_, index) =>
        index === currentMonthIndex ? '#137CF9' : '#D0E4FD'
    )

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors,
                borderWidth: 0,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#333',
                    titleFont: {
                        family: 'Roboto',
                        size: 12
                    },
                    bodyFont: {
                        family: 'Roboto',
                        size: 14
                    },
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function (context) {
                            return `${context.parsed.y.toLocaleString('ru-RU')} ₽`
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Roboto',
                            size: window.innerWidth < 1280 ? 12 : 14,
                            weight: '600'
                        },
                        color: '#7D7D7D'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#F0F0F0',
                        drawBorder: false
                    },
                    border: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Roboto',
                            size: window.innerWidth < 1280 ? 11 : 12
                        },
                        color: '#7D7D7D',
                        callback: function (value) {
                            if (value >= 1000) {
                                return (value / 1000) + 'k'
                            }
                            return value
                        }
                    }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    })
})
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