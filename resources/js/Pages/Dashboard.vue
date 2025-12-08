<template>
  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="sidebar bg-white w-64 border-r border-gray-200 flex flex-col">
      <div class="p-4 border-b border-gray-200">
        <h1 class="text-xl font-bold text-blue-600 flex items-center">
          <a href="/" class="flex items-center text-black"
            ><img
              src="/public/im/innovative.svg"
              alt="innovative designers"
              class="w-10"
            />
            Innovative POS
          </a>
          <div
            class="cursor-pointer ml-4 p-1 relative select-none"
            title="Select Business"
          >
            <div @click="showBusinessHide">
              <i data-feather="target" class="w-4 h-4"></i>
            </div>

            <div
              v-if="dropDownShowBusiness"
              class="absolute top-6 border rounded bg-white z-10"
            >
              <select
                class="border"
                v-model="userSelectBusinss"
                @change="showPayments(userSelectBusinss)"
              >
                <option
                  v-for="(item, key) in responseBusiness"
                  :key="key"
                  :value="item.id"
                >
                  {{ item.business }}
                </option>
              </select>
            </div>
          </div>
        </h1>
      </div>
      <div class="flex-1 overflow-y-auto">
        <nav class="mt-6">
          <div class="px-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
              Main
            </p>
          </div>
          <div
            href="#"
            class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 active-nav-item cursor-pointer"
            @click="activeTabs('dashboard')"
          >
            <i data-feather="home" class="w-5 h-5 mr-3"></i>
            Dashboard
          </div>

          <div
            v-for="res in backendPageslocal"
            :key="res.id"
            class="flex justify-between px-4 py-3 items-center w-full hover:bg-gray-100 active-nav-item cursor-pointer text-gray-700 anifade"
            style="animation-name: anifadepop; animation-duration: 2s"
            v-if="addProuctMenu.length != 0"
          >
            <div class="flex gap-2">
              <i data-feather="plus-circle" class="w-5 h-5 mr-1"></i>
              <a :href="`/${res.business.business_slug}/${res.slug}`" target="_blank">
                Add {{ res.title }}
              </a>
            </div>
          </div>

          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="shopping-cart" class="w-5 h-5 mr-3"></i>
            POS Terminal
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="package" class="w-5 h-5 mr-3"></i>
            Inventory
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="users" class="w-5 h-5 mr-3"></i>
            Customers
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="dollar-sign" class="w-5 h-5 mr-3"></i>
            Transactions
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="bar-chart-2" class="w-5 h-5 mr-3"></i>
            Reports
          </a>
        </nav>
        <nav class="mt-6">
          <div class="px-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
              Finance & Accounts
            </p>
          </div>
          <details class="group overflow-hidden transition-all duration-300">
            <summary
              class="flex items-center justify-between px-4 py-3 active-nav-item cursor-pointer hover:bg-gray-100"
            >
              <div class="flex gap-3">
                <i data-feather="linkedin" class="w-5 h-5 font-light text-gray-700"></i
                ><span class="text-gray-700">Income</span>
              </div>
              <svg
                class="w-5 h-5 transition-transform duration-300 group-open:rotate-180"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </summary>

            <div class="px-3 py-2 space-y-2 animate-accordion text-gray-700">
              <div
                @click="activeTabs('income')"
                class="flex items-center gap-2 p-2 rounded-md cursor-pointer hover:bg-gray-100"
              >
                <i data-feather="circle" class="w-5 h-5"></i> Income
              </div>
              <div
                @click="activeTabs('incomeCategory')"
                class="flex items-center gap-2 p-2 rounded-md cursor-pointer hover:bg-gray-100"
              >
                <i data-feather="circle" class="w-5 h-5"></i> Income Category
              </div>
            </div>
          </details>
        </nav>
        <nav class="mt-6">
          <div class="px-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
              Settings
            </p>
          </div>
          <a
            href="/export"
            class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100"
            target="_blank"
          >
            <i data-feather="edit" class="w-5 h-5 mr-3"></i>
            Page Builder
          </a>
          <div
            href="/export"
            class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100"
            @click="activeTabs('pages')"
          >
            <i data-feather="layout" class="w-5 h-5 mr-3"></i>
            Pages
          </div>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="settings" class="w-5 h-5 mr-3"></i>
            System Settings
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i data-feather="user" class="w-5 h-5 mr-3"></i>
            Account
          </a>
        </nav>
      </div>
      <div class="p-4 border-t border-gray-200">
        <div class="flex items-center">
          <img
            src="http://static.photos/people/200x200/1"
            class="w-10 h-10 rounded-full"
            alt="User"
          />
          <div class="ml-3">
            <p class="text-sm font-medium text-gray-900">
              {{ userInformation.name }}
            </p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
        </div>
        <div class="mt-2 text-center">
          <p class="text-xs text-red-500">❤❤❤❤ China Deepsite ❤❤❤❤</p>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto">
      <!-- Top Navigation -->
      <header class="bg-white shadow-sm">
        <div class="px-6 py-4 flex items-center justify-between">
          <div class="flex items-center">
            <button class="mr-4 text-gray-500 focus:outline-none">
              <i data-feather="menu"></i>
            </button>
            <div class="relative">
              <input
                type="text"
                placeholder="Search..."
                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              />
              <i data-feather="search" class="absolute left-3 top-2.5 text-gray-400"></i>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <button class="p-2 text-gray-500 hover:text-gray-700 focus:outline-none">
              <i data-feather="bell"></i>
            </button>
            <button class="p-2 text-gray-500 hover:text-gray-700 focus:outline-none">
              <i data-feather="mail"></i>
            </button>
            <button class="p-2 text-gray-500 hover:text-gray-700 focus:outline-none">
              <i data-feather="help-circle"></i>
            </button>
          </div>
        </div>
      </header>

      <!-- Dashboard Content -->
      <div v-if="activeTab === 'dashboard'">
        <main class="p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
            <div class="flex space-x-2">
              <button
                class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <i data-feather="calendar" class="w-4 h-4 inline mr-1"></i> Today
              </button>
              <button
                class="px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <i data-feather="plus" class="w-4 h-4 inline mr-1"></i> New Sale
              </button>
            </div>
          </div>

          <!-- Stats Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div
              class="dashboard-card bg-white p-6 rounded-xl shadow-sm border border-gray-100 transition-all duration-300"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-500">Today's Sales</p>
                  <h3 class="text-2xl font-bold text-gray-800 mt-1" v-if="report">
                    ${{ report.total_revenue || 0 }}
                  </h3>
                  <p class="text-xs text-green-500 mt-1 flex items-center">
                    <i data-feather="trending-up" class="w-4 h-4 mr-1"></i> 12.5% from
                    yesterday
                  </p>
                </div>
                <div class="p-3 rounded-full bg-blue-50 text-blue-600">
                  <i data-feather="dollar-sign" class="w-6 h-6"></i>
                </div>
              </div>
            </div>

            <div
              class="dashboard-card bg-white p-6 rounded-xl shadow-sm border border-gray-100 transition-all duration-300"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-500">Total Orders</p>
                  <h3 class="text-2xl font-bold text-gray-800 mt-1" v-if="report">
                    {{ report.total_orders || 0 }}
                  </h3>
                  <p class="text-xs text-green-500 mt-1 flex items-center">
                    <i data-feather="trending-up" class="w-4 h-4 mr-1"></i> 8.3% from
                    yesterday
                  </p>
                </div>
                <div class="p-3 rounded-full bg-green-50 text-green-600">
                  <i data-feather="shopping-bag" class="w-6 h-6"></i>
                </div>
              </div>
            </div>

            <div
              class="dashboard-card bg-white p-6 rounded-xl shadow-sm border border-gray-100 transition-all duration-300"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-500">New Customers</p>
                  <h3 class="text-2xl font-bold text-gray-800 mt-1">24</h3>
                  <p class="text-xs text-red-500 mt-1 flex items-center">
                    <i data-feather="trending-down" class="w-4 h-4 mr-1"></i> 2.1% from
                    yesterday
                  </p>
                </div>
                <div class="p-3 rounded-full bg-purple-50 text-purple-600">
                  <i data-feather="users" class="w-6 h-6"></i>
                </div>
              </div>
            </div>

            <div
              class="dashboard-card bg-white p-6 rounded-xl shadow-sm border border-gray-100 transition-all duration-300"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-500">Inventory Alerts</p>
                  <h3 class="text-2xl font-bold text-gray-800 mt-1">7</h3>
                  <p class="text-xs text-yellow-500 mt-1 flex items-center">
                    <i data-feather="alert-triangle" class="w-4 h-4 mr-1"></i> Items low
                    in stock
                  </p>
                </div>
                <div class="p-3 rounded-full bg-yellow-50 text-yellow-600">
                  <i data-feather="alert-circle" class="w-6 h-6"></i>
                </div>
              </div>
            </div>
          </div>

          <!-- Chart -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div
              class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 lg:col-span-2"
            >
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Sales Performance</h3>
                <div class="flex space-x-2">
                  <button
                    @click="getReport('daily')"
                    :class="[
                      'px-3 py-1 text-xs rounded-md',
                      reportType === 'daily'
                        ? 'bg-blue-50 text-blue-600'
                        : 'bg-white text-gray-600 border border-gray-300',
                    ]"
                  >
                    Daily
                  </button>
                  <button
                    :class="[
                      'px-3 py-1 text-xs rounded-md',
                      reportType === 'weekly'
                        ? 'bg-blue-50 text-blue-600'
                        : 'bg-white text-gray-600 border border-gray-300',
                    ]"
                    @click="getReport('weekly')"
                  >
                    Weekly
                  </button>
                  <button
                    :class="[
                      'px-3 py-1 text-xs rounded-md',
                      reportType === 'monthly'
                        ? 'bg-blue-50 text-blue-600'
                        : 'bg-white text-gray-600 border border-gray-300',
                    ]"
                    @click="getReport('monthly')"
                  >
                    Monthly
                  </button>
                  <div
                    class="px-3 flex py-1 text-xs bg-white text-gray-600 border border-gray-300 rounded-md gap-2"
                  >
                    <select v-model="reportType">
                      <option value="custom" selected>Custom</option>
                    </select>

                    <div
                      v-if="reportType === 'custom'"
                      class="flex justify-between gap-2"
                      :class="[reportType === 'custom' ? '' : '']"
                    >
                      <input type="date" v-model="startDate" class="border p-1 rounded" />
                      <input type="date" v-model="endDate" class="border p-1 rounded" />
                      <button
                        @click="getReport('custom')"
                        class="border p-1 rounded"
                        :class="[
                          reportType === 'custom'
                            ? 'bg-blue-50 text-blue-600'
                            : 'bg-white text-gray-600 border border-gray-300',
                        ]"
                      >
                        Get Report
                      </button>
                    </div>
                  </div>

                  <button
                    class="px-3 py-1 text-xs bg-white text-gray-600 border border-gray-300 rounded-md"
                  >
                    <i data-feather="settings" class="w-4 h-4"></i>
                  </button>
                </div>
              </div>

              <!-- Chart -->

              <!-- daily chart  -->
              <div
                class="relative h-[300px] border-l border-b border-gray-200 flex items-end"
              >
                <div v-if="activeView === 'daily'" class="w-full">
                  <div
                    class="absolute left-2 top-0 h-full flex flex-col-reverse justify-between text-xs text-gray-500 pb-2"
                  >
                    <div v-for="(tick, index) in yAxisTicksday" :key="index" class="tick">
                      {{ tick >= 1000 ? tick / 1000 + "k" : tick }}
                    </div>
                  </div>

                  <div class="flex-1 flex justify-between items-end h-full">
                    <div
                      v-for="(day, i) in chartData.sales"
                      :key="i"
                      class="flex flex-col items-center flex-1"
                    >
                      <div
                        class="flex space-x-1 items-end"
                        :style="{
                          height: (day.payment_price / maxPaymentPrice) * 17 + 'em',
                        }"
                        @mouseenter="showTooltip($event, day.payment_price)"
                        @mouseleave="hideTooltip"
                      >
                        <div
                          class="w-6 rounded bg-indigo-600 transition-all duration-700"
                          :style="{
                            height: (day.payment_price / maxPaymentPrice) * 17 + 'rem',
                          }"
                        ></div>
                      </div>
                      <span class="text-xs mt-2 mb-1">
                        {{ formatTime(day.created_at) }}</span
                      >
                    </div>
                  </div>
                  <div
                    v-if="tooltip.show"
                    class="absolute bg-gray-800 text-white text-xs px-2 py-1 rounded shadow"
                    :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
                  >
                    {{ formatCurrency(tooltip.value) }}
                  </div>
                </div>

                <!-- daily chart  -->
                <!-- Y-axis ticks -->
                <div v-if="activeView === 'weekly'" class="w-full">
                  <div
                    class="absolute left-2 top-0 h-full flex flex-col-reverse justify-between text-xs text-gray-500 pb-2"
                  >
                    <div
                      v-for="(tick, index) in yAxisTickscustom"
                      :key="index"
                      class="tick"
                    >
                      {{ tick >= 1000 ? tick / 1000 + "k" : tick }}
                    </div>
                  </div>

                  <div class="flex-1 flex justify-between items-end h-full">
                    <div
                      v-for="(total, dayName) in groupedByDay()"
                      :key="dayName"
                      class="flex flex-col items-center flex-1"
                    >
                      <div
                        class="flex space-x-1 items-end"
                        :style="{
                          height: (total / maxDayTotal()) * 17 + 'em',
                        }"
                      >
                        <div
                          class="w-6 rounded bg-indigo-600 transition-all duration-700"
                          :style="{
                            height: (total / maxDayTotal()) * 17 + 'rem',
                          }"
                          @mouseenter="showTooltip($event, total)"
                          @mouseleave="hideTooltip"
                        ></div>
                      </div>
                      <span class="text-xs mt-2 mb-1">{{ dayName }}</span>
                    </div>
                  </div>
                  <div
                    v-if="tooltip.show"
                    class="absolute bg-gray-800 text-white text-xs px-2 py-1 rounded shadow"
                    :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
                  >
                    {{ formatCurrency(tooltip.value) }}
                  </div>
                </div>

                <div class="relative h-72 flex w-full" v-if="activeView === 'monthly'">
                  <div
                    class="absolute left-2 top-0 h-full flex flex-col-reverse justify-between text-xs text-gray-500 pb-2"
                  >
                    <div v-for="(tick, index) in yAxisTicks" :key="index" class="tick">
                      {{ formatCurrency(tick) }}
                    </div>
                  </div>

                  <div class="flex-1 flex justify-between items-end h-full ml-9">
                    <div
                      v-for="(total, month) in groupedByMonth"
                      :key="month"
                      class="flex flex-col items-center flex-1"
                    >
                      <div
                        class="flex space-x-1 items-end"
                        :style="{
                          height: (total / maxMonthTotal) * 15 + 'em',
                        }"
                        @mouseenter="showTooltip($event, total)"
                        @mouseleave="hideTooltip"
                      >
                        <div
                          class="w-8 rounded bg-indigo-600 transition-all duration-700"
                          :style="{
                            height: (total / maxMonthTotal) * 15 + 'rem',
                          }"
                        ></div>
                      </div>
                      <span class="text-xs mt-2 mb-1 font-medium">{{ month }}</span>
                      <span class="text-xs text-gray-500">{{
                        formatCurrency(total)
                      }}</span>
                    </div>
                  </div>
                  <div
                    v-if="tooltip.show"
                    class="absolute bg-gray-800 text-white text-xs px-2 py-1 rounded shadow"
                    :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
                  >
                    {{ formatCurrency(tooltip.value) }}
                  </div>
                </div>

                <!-- Y-Axis Ticks -->
                <div v-if="activeView === 'custom'" class="w-full">
                  <div
                    class="absolute left-2 top-0 h-full flex flex-col-reverse justify-between text-xs text-gray-500 pb-2"
                  >
                    <div
                      v-for="(tick, index) in yAxisTickscustom"
                      :key="index"
                      class="tick"
                    >
                      {{ tick >= 1000 ? tick / 1000 + "k" : tick }}
                    </div>
                  </div>

                  <!-- Bars -->
                  <div class="flex-1 flex justify-between items-end h-full ml-10">
                    <div
                      v-for="(day, i) in groupedByRange"
                      :key="i"
                      class="flex flex-col items-center flex-1"
                    >
                      <div
                        class="flex space-x-1 items-end"
                        :style="{
                          height: (day.total / maxRangeTotal) * 16 + 'em',
                        }"
                      >
                        <div
                          class="w-6 rounded bg-indigo-600 transition-all duration-700"
                          :style="{
                            height: (day.total / maxRangeTotal) * 16 + 'rem',
                          }"
                          @mouseenter="showTooltip($event, day.total)"
                          @mouseleave="hideTooltip"
                        ></div>
                      </div>
                      <span class="text-xs mt-2 mb-1">
                        {{ day.date }}
                      </span>
                    </div>
                  </div>
                  <div
                    v-if="tooltip.show"
                    class="absolute bg-gray-800 text-white text-xs px-2 py-1 rounded shadow"
                    :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
                  >
                    {{ formatCurrency(tooltip.value) }}
                  </div>
                </div>
              </div>

              <!-- <div v-if="report">
                <p>Total Orders: {{ report.total_orders }}</p>
                <p>Total Revenue: {{ report.total_revenue }}</p>
                <p>Total Products Sold: {{ report.total_products_sold }}</p>
              </div> -->
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
              <div class="">
                <div class="flex justify-between items-center mb-4">
                  <h2 class="text-xl font-bold">🔥 Top Selling Products</h2>
                  <div class="cursor-pointer">
                    <i data-feather="settings" class="w-4 h-4"></i>
                  </div>
                </div>

                <div
                  v-for="(product, i) in topProducts"
                  :key="i"
                  class="flex items-center gap-4 mb-4 p-3 border rounded-lg shadow-sm"
                >
                  <img
                    :src="JSON.parse(product.form_json)[selectedImage]"
                    alt="Product"
                    class="w-16 h-16 object-cover rounded-lg border"
                  />

                  <div class="flex-1">
                    <p class="font-medium">
                      {{ i + 1 }}.
                      {{ JSON.parse(product.form_json)[selectedTitle] }}

                      <span class="text-gray-500">({{ product.total_sold }} sold)</span>
                    </p>

                    <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                      <div
                        class="bg-green-600 h-3"
                        :style="{ width: getPercent(product.total_sold) + '%' }"
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Transactions -->
          <div class="relative">
            <div
              class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 w-full mb-6 absolute"
              v-if="settingBox"
            >
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Sets Workflow</h3>
                <div class="flex justify-between items-center">
                  <div class="cursor-pointer hover:text-red-500" title="Layout Settings">
                    <i data-feather="settings" class="w-4 h-4 mr-4"></i>
                  </div>
                  <div
                    class="cursor-pointer hover:text-green-500"
                    title="Layout Settings"
                    @click="saveSettingsSubmitedData"
                  >
                    <i data-feather="save" class="w-4 h-4 mr-4"></i>
                  </div>
                  <div
                    class="cursor-pointer hover:text-red-500"
                    title="Layout Settings"
                    @click="cancelSettingsSubmitedData"
                  >
                    <i data-feather="x-square" class="w-4 h-4 mr-4"></i>
                  </div>

                  <button class="text-sm text-blue-600 hover:text-blue-800">
                    View All
                  </button>
                </div>
              </div>
              <div class="">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        ID
                      </th>

                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Order ID
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Product_name
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Customer
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Quantity
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Date
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Amount
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Status
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Action
                      </th>
                    </tr>
                  </thead>
                  <thead class="">
                    <tr>
                      <th
                        scope="col"
                        class="px-6 py-4 whitespace-nowrap text-sm text-start font-medium text-gray-900"
                      >
                        001
                      </th>

                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-96"
                      >
                        ID

                        <div class="">
                          <p class="font-bold text-lg text-blue-600 border mb-3 p-2">
                            <select class="p-1 w-full" v-model="business_id_save">
                              <option value="" disabled>Select Business</option>
                              <option
                                v-for="(item, key) in responseBusiness"
                                :key="key"
                                :value="item.id"
                              >
                                {{ item.business }}
                              </option>
                            </select>
                            <select class="p-1 w-full" v-model="selectedTitle">
                              <option value="">Select Title</option>
                              <option
                                v-for="(item, key) in JSON.parse(
                                  SubmitedPayments[0].product_titles[0]
                                )"
                                :key="key"
                                :value="key"
                              >
                                {{ key }}
                              </option>
                            </select>
                          </p>
                          <div class="flex justify-between gap-2 border p-2">
                            <div class="text-sm text-gray-500">
                              <select class="p-1" v-model="selectedImage">
                                <option value="" selected>Select none</option>
                                <option
                                  v-for="(item, key) in JSON.parse(
                                    SubmitedPayments[0].product_titles[0]
                                  )"
                                  :key="key"
                                  :value="key"
                                >
                                  {{ key }}
                                </option>
                              </select>
                            </div>
                            <div class="">
                              <p class="text-sm text-gray-500">
                                <select class="p-1" v-model="selectedPrice">
                                  <option value="" selected>Select none</option>
                                  <option
                                    v-for="(item, key) in JSON.parse(
                                      SubmitedPayments[0].product_titles[0]
                                    )"
                                    :key="key"
                                    :value="key"
                                  >
                                    {{ key }}
                                  </option>
                                </select>
                                <!-- <select class="p-1" v-model="selectedQuantity">
                                  <option value="" disabled selected>
                                    Select Quantity
                                  </option>
                                  <option
                                    v-for="(item, key) in JSON.parse(
                                      SubmitedPayments[0].product_titles[0]
                                    )"
                                    :key="key"
                                    :value="key"
                                  >
                                    {{ key }}
                                  </option>
                                </select> -->
                                <!-- <select class="p-1" v-model="selectedSome">
                                  <option value="" disabled selected>Select Some</option>
                                  <option
                                    v-for="(item, key) in JSON.parse(
                                      SubmitedPayments[0].product_titles[0]
                                    )"
                                    :key="key"
                                    :value="key"
                                  >
                                    {{ key }}
                                  </option>
                                </select> -->
                              </p>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        <p class="font-bold text-lg text-blue-600">
                          <select class="p-1" v-model="selectedonlyTitle">
                            <option value="" disabled selected>Select Title</option>
                            <option
                              v-for="(item, key) in JSON.parse(
                                SubmitedPayments[0].product_titles[0]
                              )"
                              :key="key"
                              :value="key"
                            >
                              {{ key }}
                            </option>
                          </select>
                        </p>
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Customer
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Quantity
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Date
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Amount
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Status
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Action
                      </th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Transactions</h3>
                <div class="flex justify-between items-center">
                  <div
                    class="cursor-pointer hover:text-red-500"
                    title="Layout Settings"
                    @click="showSettingsBox"
                  >
                    <i data-feather="settings" class="w-4 h-4 mr-4"></i>
                  </div>

                  <button class="text-sm text-blue-600 hover:text-blue-800">
                    View All
                  </button>
                </div>
              </div>
              <div class="">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        ID
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Order ID
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Product_name
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Customer
                      </th>

                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Date
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Amount
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Status
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Action
                      </th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="form in SubmitedPayments" :key="form.id">
                      <td
                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                      >
                        {{ form.id }}
                      </td>
                      <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <!-- {{ form.payment_products }} -->
                        <!-- card show product with image -->
                        <div
                          v-for="(item, index) in form.product_titles"
                          :key="index"
                          class="p-2 w-86"
                        >
                          <p class="text-sm text-gray-600 mb-3 p-2">
                            {{ JSON.parse(item)[selectedTitle] }}
                          </p>
                          <div
                            class="flex justify-between gap-2 p-2 w-44 h-20 object-contain"
                          >
                            <div class="" v-if="JSON.parse(item)[selectedImage] != null">
                              <img
                                :src="JSON.parse(item)[selectedImage]"
                                alt="Selected Image"
                                class="w-20 h-16"
                              />
                            </div>
                            <div class="" v-if="JSON.parse(item) != null">
                              <p class="text-sm text-gray-500">
                                Rs : {{ JSON.parse(item)[selectedPrice] }}
                                <!-- {{ JSON.parse(item)[selectedQuantity] }}
                                {{ JSON.parse(item)[selectedSome] }} -->
                              </p>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <div
                          v-for="(item, index) in form.product_titles"
                          :key="index"
                          class="p-2 w-60"
                        >
                          <p class="text-sm text-blue-600 mb-3 p-2">
                            {{ JSON.parse(item)[selectedonlyTitle] }}
                          </p>
                        </div>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <strong
                          class="flex"
                          v-for="(key, value) in JSON.parse(form.payment_user)"
                        >
                          <!-- {{ value }} : {{ key }} &nbsp; || &nbsp; -->
                          <label for="" class="">{{ value }} : &nbsp;</label>
                          <p class="font-light text-blue-600">{{ key }}</p>
                        </strong>
                      </td>

                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ formatDate(form.created_at) }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        Rs :{{ form.payment_price }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <span
                          class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"
                          >Completed</span
                        >
                      </td>

                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button @click="deletePayment(form.id)">
                          <i class="hover:text-red-500 fa-solid fa-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </main>
      </div>
      <!-- income Content  -->
      <div v-if="activeTab === 'income'">
        <main class="p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
              Income Overview <br /><span class="text-[14px] font-light"
                >Manage your income</span
              >
            </h2>
            <div>
              <button
                class="flex items-center justify-between gap-3 text-white bg-blue-600 border rounded px-3 py-2"
                @click="openIncome"
              >
                <i data-feather="plus" class="w-4 h-4"></i> Add New
              </button>
            </div>
          </div>
          <div class="border rounded bg-white shadow-md">
            <!-- Header / Top bar -->
            <div class="p-4 border-b flex justify-between items-center">
              <div class="relative">
                <input type="text" class="border rounded p-2 pl-7" placeholder="Search" />
                <i
                  data-feather="search"
                  class="w-4 h-4 absolute top-3 left-2 text-gray-400"
                ></i>
              </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
              <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                  <tr>
                    <th class="px-4 py-2">
                      <input type="checkbox" class="border rounded" />
                    </th>
                    <th class="px-4 py-2">Code</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Added Date</th>
                    <th class="px-4 py-2 text-center"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="hover:bg-gray-50 border-b">
                    <td class="px-4 py-2">
                      <input type="checkbox" class="border rounded" />
                    </td>

                    <td class="px-4 py-2">INCA849</td>
                    <td class="px-4 py-2">Foreign investment</td>
                    <td class="px-4 py-2">24 Dec 2024</td>
                    <td class="px-4 py-2 text-center">
                      <button class="px-2 py-1 bg-yellow-400 text-white rounded">
                        <i data-feather="edit" class="w-4 h-4"></i>
                      </button>
                      <button class="px-2 py-1 bg-red-500 text-white rounded ml-2">
                        <i data-feather="trash" class="w-4 h-4"></i>
                      </button>
                    </td>
                  </tr>
                  <tr class="hover:bg-gray-50 border-b">
                    <td class="px-4 py-2">
                      <input type="checkbox" class="border rounded" />
                    </td>

                    <td class="px-4 py-2">INCA48</td>
                    <td class="px-4 py-2">Product Export</td>
                    <td class="px-4 py-2">10 Dec 2024</td>
                    <td class="px-4 py-2 text-center">
                      <button class="px-2 py-1 bg-yellow-400 text-white rounded">
                        <i data-feather="edit" class="w-4 h-4"></i>
                      </button>
                      <button class="px-2 py-1 bg-red-500 text-white rounded ml-2">
                        <i data-feather="trash" class="w-4 h-4"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Footer -->
            <div class="p-3 border-t flex justify-between text-sm text-gray-600">
              <span>Showing 1 to 2 of 2 entries</span>
              <div class="flex gap-2">
                <button class="px-3 py-1 border rounded">Prev</button>
                <button class="px-3 py-1 border rounded bg-blue-500 text-white">1</button>
                <button class="px-3 py-1 border rounded">Next</button>
              </div>
            </div>
          </div>
        </main>
      </div>
      <!-- Add category Content -->
      <div v-if="activeTab === 'incomeCategory'">
        <main class="p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
              Income Category <br /><span class="text-[14px] font-light"
                >Manage your income</span
              >
            </h2>
            <div>
              <button
                class="flex items-center justify-between gap-3 text-white bg-blue-600 border rounded px-3 py-2"
                @click="openIncomeCategory"
              >
                <i data-feather="plus" class="w-4 h-4"></i> Add Category
              </button>
            </div>
          </div>
          <div class="border rounded bg-white shadow-md">
            <!-- Header / Top bar -->
            <div class="p-4 border-b flex justify-between items-center">
              <div class="relative">
                <input type="text" class="border rounded p-2 pl-7" placeholder="Search" />
                <i
                  data-feather="search"
                  class="w-4 h-4 absolute top-3 left-2 text-gray-400"
                ></i>
              </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
              <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                  <tr>
                    <th class="px-4 py-2">
                      <input type="checkbox" class="border rounded" />
                    </th>
                    <th class="px-4 py-2">Code</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Added Date</th>
                    <th class="px-4 py-2 text-center"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="value in categoryData[0]"
                    :key="value.id"
                    class="hover:bg-gray-50 border-b"
                  >
                    <td class="px-4 py-2">
                      <input type="checkbox" class="border rounded" />
                    </td>

                    <td class="px-4 py-2">
                      INC{{ value.id || JSON.parse(value.form_json).code }}
                    </td>
                    <td class="px-4 py-2">{{ JSON.parse(value.form_json).Category }}</td>
                    <td class="px-4 py-2">
                      {{ new Date(value.created_at).toLocaleDateString() }}
                    </td>
                    <td class="px-4 py-2 text-center">
                      <button class="px-2 py-1 bg-yellow-400 text-white rounded">
                        <i data-feather="edit" class="w-4 h-4"></i>
                      </button>
                      <button class="px-2 py-1 bg-red-500 text-white rounded ml-2">
                        <i data-feather="trash" class="w-4 h-4"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Footer -->
            <div class="p-3 border-t flex justify-between text-sm text-gray-600">
              <span>Showing 1 to 2 of 2 entries</span>
              <div class="flex gap-2">
                <button class="px-3 py-1 border rounded">Prev</button>
                <button class="px-3 py-1 border rounded bg-blue-500 text-white">1</button>
                <button class="px-3 py-1 border rounded">Next</button>
              </div>
            </div>
          </div>
        </main>
      </div>

      <!-- Pages Content  -->
      <div v-if="activeTab === 'pages'">
        <div class="p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pages Overview</h2>
            <div class="flex space-x-2">
              <button
                class="px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                @click="openNewPageSeciton"
              >
                <i data-feather="plus" class="w-4 h-4 inline mr-1"></i> New Page
              </button>
            </div>
          </div>
          <div class="grid grid-cols-3 gap-3">
            <div class="col-span-2 p-4 rounded">
              <h3>Front Pages</h3>
              <div class="grid grid-cols-2 gap-6">
                <!-- Frontend Pages -->
                <div class="col-span-1 p-4 rounded bg-gray-50">
                  <!-- Frontend Pages -->
                  <div class="col-span-1 p-4 rounded bg-gray-50">
                    <h3 class="font-semibold text-lg mb-3">Frontend Pages</h3>
                    <div class="space-y-3">
                      <div
                        v-for="res in frontendPages"
                        :key="res.id"
                        class="flex justify-between items-center p-2 bg-blue-100 rounded hover:bg-blue-200"
                      >
                        <span class="font-medium text-sm">{{ res.title }}</span>
                        <div class="flex gap-2">
                          <div
                            class="cursor-pointer hover:text-red-400"
                            @click="deleteFullPage(res.id)"
                          >
                            <i data-feather="trash" class="w-5"></i>
                          </div>
                          <div
                            class="cursor-pointer hover:text-green-400"
                            @click="updatePageGet(res.id)"
                          >
                            <i data-feather="tool" class="w-5"></i>
                          </div>
                          <!-- Preview -->
                          <a
                            :href="`/${res.business.business_slug}/${res.slug}`"
                            target="_blank"
                            class="text-xs px-2 py-1 bg-white border border-blue-300 rounded hover:bg-blue-50"
                          >
                            Preview
                          </a>
                          <!-- Editor -->
                          <a
                            :href="`/export`"
                            @click.prevent="openEditor(res.id)"
                            target="_blank"
                            class="text-xs px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                          >
                            Editor
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Backend Pages -->
                <div class="col-span-1 p-4 rounded bg-gray-50">
                  <!-- <h3 class="font-semibold text-lg mb-3">Backend Pages</h3> -->
                  <!-- <div class="grid grid-cols-1 gap-3">
                    <a
                      v-for="res in backendPages"
                      :key="res.id"
                      :href="`/${res.business.business_slug}/${res.slug}`"
                      target="_blank"
                      class="p-2 bg-green-100 rounded text-sm hover:bg-green-200"
                    >
                      <i data-feather="eye-off" class="w-4 h-4 inline mr-1"></i>
                      {{ res.title }} Preview
                    </a>
                  </div> -->
                  <!-- Sidebar: Backend Pages List -->

                  <!-- <div class="grid grid-cols-1 gap-3">
                    <button
                      v-for="res in backendPages"
                      :key="res.id"
                      @click="selectedPage = res"
                      class="p-2 bg-green-100 rounded text-sm hover:bg-green-200 text-left w-full"
                    >
                      <i data-feather="eye-off" class="w-4 h-4 inline mr-1"></i>
                      {{ res.title }} Preview
                    </button>
                  </div> -->
                  <div class="col-span-1 p-4 rounded bg-gray-50">
                    <h3 class="font-semibold text-lg mb-3">Backend Pages</h3>
                    <div class="space-y-3">
                      <div
                        v-for="res in backendPages"
                        :key="res.id"
                        class="flex justify-between items-center p-2 bg-green-100 rounded hover:bg-green-200"
                      >
                        <span class="font-medium text-sm">{{ res.title }}</span>
                        <div class="flex gap-2">
                          <!-- Preview -->
                          <!-- <button
                            v-for="res in backendPages"
                            :key="res.id"
                            @click="selectedPage = res"
                            class="bg-green-100 rounded text-sm hover:bg-green-200 text-left w-full text-[12px]"
                          >
                            <i data-feather="eye" class="w-4 h-4 inline mr-1"></i>
                            Submission
                          </button> -->
                          <div
                            class="cursor-pointer hover:text-red-400"
                            @click="deleteFullPage(res.id)"
                          >
                            <i data-feather="trash" class="w-5"></i>
                          </div>
                          <div
                            class="cursor-pointer hover:text-green-400"
                            @click="updatePageGet(res.id)"
                          >
                            <i data-feather="tool" class="w-5"></i>
                          </div>
                          <a
                            :href="`/${res.business.business_slug}/${res.slug}`"
                            target="_blank"
                            class="text-xs px-2 py-1 bg-white border border-green-300 rounded hover:bg-green-50"
                          >
                            Preview
                          </a>
                          <!-- Editor -->
                          <a
                            :href="`/editor`"
                            @click.prevent="openEditor(res.id)"
                            target="_blank"
                            class="text-xs px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700"
                          >
                            Editor
                          </a>
                          <div @click.prevent="addProductMenuInLocal(res.id)">
                            <i data-feather="plus-circle"></i>
                          </div>
                          <div
                            @click="removeProductMenuInLocal(res.id)"
                            class="text-red-500 text-xs hover:text-red-700"
                          >
                            <i data-feather="x-circle"> </i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- preview pages  -->
                <div class="col-span-2 bg-red-50">
                  <!-- Main Section: Page Preview -->
                  <div class="col-span-1 p-4 rounded bg-white border">
                    <h3 class="font-semibold text-lg mb-3">Page Preview</h3>

                    <div v-if="selectedPage">
                      <h4 class="text-xl font-bold mb-2">{{ selectedPage.title }}</h4>
                      <div class="prose max-w-none" v-html="selectedPage.content"></div>
                    </div>

                    <div v-else class="text-gray-500 text-sm">
                      Select a page from the left to view its content.
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div v-if="newPageActiveSection" class="col-span-1 border p-4 rounded">
              <h2 class="text-2xl font-bold mb-4">Create New Page</h2>
              <form @submit.prevent="submitPage" class="">
                <input
                  v-model="formPage.title"
                  placeholder="Title"
                  class="input mb-2 w-full border p-2 rounded"
                />
                <input
                  v-model="formPage.slug"
                  placeholder="Slug (e.g., about-us)"
                  class="input mb-2 w-full border p-2 rounded"
                />
                <textarea
                  v-model="formPage.content"
                  placeholder="Page content (HTML)"
                  class="input mb-2 w-full h-32 border p-2 rounded"
                ></textarea>
                <input
                  v-model="formPage.meta_title"
                  placeholder="Meta Title"
                  class="input mb-2 w-full border p-2 rounded"
                />
                <textarea
                  v-model="formPage.meta_description"
                  placeholder="Meta Description"
                  class="input mb-2 w-full h-24 border p-2 rounded"
                ></textarea>
                <select
                  v-if="responseBusiness.length"
                  v-model="formPage.business_id"
                  class="border border-gray-300 rounded p-1"
                >
                  <option
                    class="p-3 border-b"
                    v-for="business in responseBusiness"
                    :key="business.id"
                    :value="business.id"
                  >
                    {{ business.business }}
                  </option>
                </select>

                <!-- fallback option -->
                <select v-else disabled class="border border-gray-300 rounded p-1">
                  <option>Loading businesses...</option>
                </select>

                <select v-model="formPage.page_type" class="border rounded block p-2">
                  <option :value="0">FrontEnd</option>
                  <option :value="1">BackEnd</option>
                </select>
                <button
                  type="submit"
                  class="btn bg-blue-600 text-white px-4 py-2 mt-4 rounded submitbutton"
                >
                  Create Page
                </button>
              </form>
              <p v-if="success" class="text-green-600 mt-2 rounded">
                Page created successfully!
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Overlay -->
    <!-- Modal -->
    <div
      class="absolute inset-0 bg-[rgba(74,74,74,0.45)] flex justify-center items-center"
      v-if="incomeAddNewModalBox"
      @click.self="incomeAddNewClose"
    >
      <div class="w-[500px] bg-white p-8 rounded-lg shadow-lg">
        <DynamicPage
          :userSelectBusinss="userSelectBusinss"
          :pageType="activePageType"
          @close="incomeAddNewClose"
        />
      </div>
    </div>
  </div>
</template>
<script setup>
import { onMounted, onUpdated } from "vue";
import feather from "feather-icons";
// import modelBox from "@/components/Income.vue";
// import incomeCategory from "@/components/incomeCategory.vue";
import DynamicPage from "../components/DynamicPage.vue";

// replace icons when component is mounted or updated
onMounted(() => {
  feather.replace();
});
onUpdated(() => {
  feather.replace();
});
</script>
<script>
import axios from "axios";
import { toast } from "vue3-toastify";
import "vue3-toastify/dist/index.css";

export default {
  data() {
    return {
      responseBusiness: [], // ✅ no more undefined
      success: false,
      userInformation: [],
      SubmitedPayments: [],
      activeTab: "dashboard",
      formPage: {
        title: "",
        slug: "",
        content: "",
        meta_title: "",
        meta_description: "",
        page_type: "0",
        business_id: "",
      },
      responsePages: [],
      newPageActiveSection: false,
      responsePages: {
        type: Array,
        required: true,
      },

      selectedPage: null, // selected page data
      addProuctMenu: [],
      pageDataForUpdate: {},
      settingBox: false,
      orderDashboardStructure: [],
      // select values save in database <<<<<<<<
      selectedTitle: "",
      selectedImage: "",
      selectedPrice: "",
      selectedQuantity: "",
      selectedSome: "",
      selectedonlyTitle: "",

      business_id_save: "",

      selectedData: {
        title: null,
        image: null,
        price: null,
        quantity: null,
        some: null,
        onlyTitle: null,
      },
      // select values save in database <<<<<<<<
      reportType: "weekly",
      startDate: "",
      endDate: "",
      report: null,
      productId: "",
      products: [], // preload with product list

      dropDownShowBusiness: false,
      userSelectBusinss: null,

      topProducts: [],
      maxSold: 1, // prevent divide by zero
      show: false,
      activeView: "weekly",

      chartData: [],
      maxY: 50,

      tooltip: {
        show: false,
        value: 0,
        x: 0,
        y: 0,
      },

      // incomeAddNewModalBox
      incomeAddNewModalBox: false,
      activePageType: null, // 👈 decides which page to load
      userSelectBusinss: null,
      categoryData: null,
    };
  },
  computed: {
    backendPages() {
      return Array.isArray(this.responsePages)
        ? this.responsePages.filter((p) => p.page_type === 1 && p.business)
        : [];
    },
    frontendPages() {
      return Array.isArray(this.responsePages)
        ? this.responsePages.filter((p) => p.page_type === 0)
        : [];
    },
    backendPageslocal() {
      if (!Array.isArray(this.responsePages)) return [];

      return this.responsePages.filter(
        (p) => p.page_type === 1 && this.addProuctMenu.includes(p.id)
      );
    },
    maxPaymentPrice() {
      // find largest payment value
      return Math.max(...this.chartData.sales.map((s) => s.payment_price)) || 1;
    },
    yAxisTicksday() {
      const step = Math.ceil(this.maxPaymentPrice / 10);
      const ticks = [];
      console.log("ticks", ticks);

      for (let i = 0; i <= this.maxPaymentPrice; i += step) {
        ticks.push(i);
      }

      // ensure max is included (even if not divisible by step)
      if (ticks[ticks.length - 1] !== this.maxPaymentPrice) {
        ticks.push(this.maxPaymentPrice);
      }

      return ticks;
    },
    maxWeekPayment() {
      // find largest weekly total
      if (!this.groupedByWeek.length) return 1;
      return Math.max(...this.groupedByWeek.map((w) => w.total)) || 1;
    },

    yAxisTicksWeek() {
      const max = this.maxWeekPayment;
      const step = Math.ceil(max / 10); // 10 segments for smoother scale
      const ticks = [];

      for (let i = 0; i <= max; i += step) {
        ticks.push(i);
      }

      // ensure max is included
      if (ticks[ticks.length - 1] !== max) {
        ticks.push(max);
      }

      return ticks;
    },

    groupedByMonth() {
      if (!this.chartData || !this.chartData.sales) return {};

      const months = {};

      this.chartData.sales.forEach((item) => {
        if (!item.created_at || !item.payment_price) return;

        const date = new Date(item.created_at);
        const monthName = date.toLocaleDateString("en-US", { month: "short" });

        // Sum up all payments for each month
        months[monthName] = (months[monthName] || 0) + Number(item.payment_price);
      });

      return months;
    },

    maxMonthTotal() {
      const values = Object.values(this.groupedByMonth);
      return values.length ? Math.max(...values) : 1;
    },

    yAxisTicks() {
      const step = this.maxMonthTotal / 7;
      const ticks = [];
      for (let i = 0; i <= this.maxMonthTotal; i += step) {
        ticks.push(Math.round(i));
      }
      return ticks;
    },

    // ✅ Create dynamic ticks
    yAxisTickscustom() {
      if (!this.chartData || !this.chartData.sales) return [];
      const max = this.maxRangeTotal;
      const step = Math.ceil(max / 10);
      return Array.from({ length: 11 }, (_, i) => i * step);
    },

    // ✅ Group data by day inside the selected range
    groupedByRange() {
      if (!this.chartData || !this.chartData.sales) return [];

      const grouped = {};

      this.chartData.sales.forEach((item) => {
        if (!item.created_at || !item.payment_price) return;

        const date = new Date(item.created_at);
        const day = date.toLocaleDateString("en-US", { month: "short", day: "numeric" });

        grouped[day] = (grouped[day] || 0) + Number(item.payment_price);
      });

      return Object.keys(grouped).map((date) => ({
        date,
        total: grouped[date],
      }));
    },

    // ✅ Max value for scaling
    maxRangeTotal() {
      if (!this.groupedByRange.length) return 1;
      return Math.max(...this.groupedByRange.map((d) => d.total)) || 1;
    },
  },
  async created() {
    axios
      .get("/api/user-name")
      .then((res) => {
        this.userInformation = res.data;
      })
      .catch((error) => {
        console.log(error);
      });

    // get ther Order json data
    axios
      .get("/api/order-structure")
      .then((res) => {
        this.orderDashboardStructure = res.data;
        console.log(this.orderDashboardStructure);
      })
      .catch((error) => {
        console.log(error);
      });
  },
  mounted() {
    this.getAllLinks();
    this.getAllBusiness();
    const saved = localStorage.getItem("backendpages");
    if (saved) {
      this.addProuctMenu = JSON.parse(saved);
    }

    // this.fetchTopSales();
    // Trigger animation when mounted
    setTimeout(() => {
      this.show = true;
    }, 200);
  },
  methods: {
    // payment show and delete
    showPayments(businessId) {
      console.log(businessId);
      let url = "/api/payments";

      if (businessId) {
        // if business selected, call filtered API
        url = `/api/payments/${businessId}`;
      }
      axios
        .get(url)
        .then((res) => {
          console.log("Form data:", res.data); // debugging
          this.SubmitedPayments = res.data.forms; // store in data
          this.getReport("weekly"); // will run once when component loads
          this.fetchTopSales(this.userSelectBusinss);
          this.loadOrderStructure(this.userSelectBusinss);
          this.getAllLinks(this.userSelectBusinss);
        })
        .catch((error) => {
          console.error("error:", error);
        });
    },
    deletePayment(id) {
      if (!confirm("Are you sure you want to delete this form?")) return;
      axios
        .delete(`/api/payment-delete/${id}`)
        .then((res) => {
          console.log(res);
          this.showPayments();
        })
        .catch((error) => {
          console.error("error:", error);
        });
    },
    formatDate(dateString) {
      if (!dateString) return "-";
      const options = {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
      };
      return new Date(dateString).toLocaleDateString("en-US", options);
    },
    // payment show and delete

    // tab active for main layout show tabs by click to action dashboard
    activeTabs(tab) {
      this.activeTab = tab;
      if (tab === "incomeCategory") {
        this.getAllCategories();
      }
    },

    // Get all Links or Pages show on top side on the screen
    async getAllLinks() {
      try {
        const res = await axios.get(`/api/get-all-links/${this.userSelectBusinss || ""}`);
        this.responsePages = res.data;
        console.log("page", this.responsePages);
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },
    openNewPageSeciton() {
      // this.newPageActiveSection = !this.newPageActiveSection;
      this.newPageActiveSection = true;

      this.formPage = {};
    },
    // Get all Business name show on the top screen
    async getAllBusiness() {
      try {
        const res = await axios.get("/api/businesses");
        // console.log(res);

        this.responseBusiness = res.data;
        if (this.responseBusiness.length > 0) {
          this.userSelectBusinss = this.responseBusiness[0].id;
          if (this.responseBusiness.length > 0) {
            this.showPayments(this.userSelectBusinss);
            this.fetchTopSales(this.userSelectBusinss);
          } else {
            this.showPayments(); // fallback → load all
          }
        }
        console.log(this.responseBusiness);
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },
    openEditor(id) {
      // Save ID in localStorage
      localStorage.setItem("lastSelectedPage", id);

      // Navigate to /export
      window.location.href = "/export";
    },

    // go to product page show and remove call from localStorage >>>>>>>>>>>>>>>>>
    addProductMenuInLocal(id) {
      // Ensure it's an array
      if (!Array.isArray(this.addProuctMenu)) {
        this.addProuctMenu = [];
      }

      // Avoid duplicates
      if (!this.addProuctMenu.includes(id)) {
        this.addProuctMenu.push(id);
      }

      // Store as JSON array
      localStorage.setItem("backendpages", JSON.stringify(this.addProuctMenu));
    },
    removeProductMenuInLocal(id) {
      // Remove the ID
      this.addProuctMenu = this.addProuctMenu.filter((pageId) => pageId !== id);

      // Save updated array
      localStorage.setItem("backendpages", JSON.stringify(this.addProuctMenu));
    },
    // go to product page show and remove call from localStorage  >>>>>>>>>>>>>>>>
    // page delele and update <<<<<<<<<<<<<<<<<<<<<<<<<<<
    async submitPage(e) {
      e.preventDefault();

      try {
        if (this.formPage.id) {
          // ✅ Update existing page
          await axios.put(`/api/pages-put/${this.formPage.id}`, this.formPage);
          this.success = "Page updated successfully!";
        } else {
          // ✅ Create new page
          await axios.post("/api/pages", this.formPage);
          this.success = "Page created successfully!";
        }

        // Reset form after success
        this.formPage = {
          id: null,
          title: "",
          slug: "",
          content: "",
          meta_title: "",
          meta_description: "",
          page_type: "",
          business_id: "",
        };

        // Refresh list
        this.getAllLinks();
      } catch (e) {
        console.error(e);
        alert("Error saving page: " + (e.response?.data?.message || e.message));
      }
    },
    updatePageGet(id) {
      this.newPageActiveSection = true;
      axios
        .get(`/api/update-page-get/${id}`)
        .then((res) => {
          const data = res.data.pageData;

          // ✅ Fill the formPage object with response values
          this.formPage = {
            id: data.id,
            title: data.title,
            slug: data.slug,
            content: data.content,
            meta_title: data.meta_title,
            meta_description: data.meta_description,
            business_id: data.business_id,
            page_type: data.page_type,
          };

          console.log("Form pre-filled:", this.formPage);
        })
        .catch((error) => {
          console.error(error);
        });
    },
    deleteFullPage(id) {
      if (!confirm("Are you sure you want to delete this form?")) return;

      axios
        .delete(`/api/page-delete/${id}`)
        .then((res) => {
          console.log(res);
          this.getAllLinks();
          toast.success(res.data.message);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    // page delele and update <<<<<<<<<<<<<<<<<<<<<<<<<<<

    // Dashboard submited data settings save and show for login users >>>>>>>>>>>>>>>>>
    saveSettingsSubmitedData() {
      this.settingBox = false;
      console.log("save");
      const data = {
        title: this.selectedTitle,
        image: this.selectedImage,
        price: this.selectedPrice,
        quantity: this.selectedQuantity,
        some: this.selectedSome,
        onlyTitle: this.selectedonlyTitle,
      };
      console.log("Saved Data:", data);
      axios
        .post("/api/order-structure-save", {
          business_id: this.business_id_save,
          data: data,
        })
        .then((res) => {
          console.log(res);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    showSettingsBox() {
      this.settingBox = true;
    },
    cancelSettingsSubmitedData() {
      this.settingBox = false;
    },
    async loadOrderStructure() {
      try {
        const res = await axios.get(`/api/order-structure/${this.userSelectBusinss}`);
        if (res.data && res.data.elements) {
          // elements is JSON string in DB → parse
          this.selectedData = JSON.parse(res.data.elements);

          const saved = JSON.parse(res.data.elements);
          // fill v-models with saved values
          this.selectedTitle = saved.title;
          this.selectedImage = saved.image;
          this.selectedPrice = saved.price;
          this.selectedQuantity = saved.quantity;
          this.selectedSome = saved.some;
          this.selectedonlyTitle = saved.onlyTitle;
          console.log(this.selectedData);
        }
        this.business_id_save = res.data.businessId;
      } catch (error) {
        console.error("Error loading order structure:", error);
      }
    },
    // daily, weekly, monthly, or custom reports.
    getReport(range) {
      this.reportType = range;
      console.log(range);
      if (range) {
        if (range === "daily") {
          this.activeView = "daily";
        } else if (range === "weekly") {
          this.activeView = range;
        } else if (range === "monthly") {
          this.activeView = range;
        } else {
          this.activeView = range;
        }
      }

      axios
        .post("/api/sales-report", {
          type: range || this.reportType, // ✅ fallback to v-model
          start_date: this.startDate,
          end_date: this.endDate,
          business_id: this.userSelectBusinss,
        })
        .then((res) => {
          this.report = res.data;

          this.chartData = this.report;
          console.log("the data return from ", this.chartData);
        });
    },

    showBusinessHide() {
      this.dropDownShowBusiness = !this.dropDownShowBusiness;
    },
    async fetchTopSales() {
      try {
        const res = await axios.get(
          `/api/user-top-sales/${this.userSelectBusinss || ""}`
        );
        this.topProducts = res.data.top_products;
        if (this.topProducts.length > 0) {
          this.maxSold = Math.max(...this.topProducts.map((p) => p.total_sold));
        }
        console.log(res);
      } catch (error) {
        console.error("Error loading user top sales:", error);
      }
    },
    getPercent(sold) {
      return Math.round((sold / this.maxSold) * 100);
    },

    formatTime(datetime) {
      if (!datetime) return "";
      const date = new Date(datetime);

      // ✅ 12-hour format with AM/PM
      return date.toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit",
        hour12: true,
      });

      // ✅ If you want 24-hour format instead:
      // return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
    },
    formatCurrency(val) {
      return val >= 1000 ? (val / 1000).toFixed(1) + "k" : val;
    },
    groupedByDay() {
      if (!this.chartData || !this.chartData.sales) return {};

      const days = { Mon: 0, Tue: 0, Wed: 0, Thu: 0, Fri: 0, Sat: 0, Sun: 0 };

      this.chartData.sales.forEach((item) => {
        if (!item.created_at || !item.payment_price) return;

        const date = new Date(item.created_at);
        const dayName = date.toLocaleDateString("en-US", { weekday: "short" }); // Mon, Tue...
        days[dayName] = (days[dayName] || 0) + Number(item.payment_price);
      });

      return days;
    },
    maxDayTotal() {
      const values = Object.values(this.groupedByDay());
      return values.length ? Math.max(...values) : 1;
    },
    showTooltip(event, value) {
      const rect = event.target.getBoundingClientRect();
      this.tooltip = {
        show: true,
        value,
        x:
          rect.left +
          rect.width / 2 -
          event.target.offsetParent.getBoundingClientRect().left,
        y: rect.top - event.target.offsetParent.getBoundingClientRect().top - 25,
      };
    },
    hideTooltip() {
      this.tooltip.show = false;
    },

    openIncome() {
      this.activePageType = "income";
      this.incomeAddNewModalBox = true;
    },
    openIncomeCategory() {
      this.activePageType = "income-category";
      this.incomeAddNewModalBox = true;
    },
    incomeAddNewClose() {
      this.incomeAddNewModalBox = false;
      this.activePageType = null;
    },

    // get income categories works get from darabase
    getAllCategories() {
      console.log(this.userSelectBusinss);
      axios
        .get(`api/get-categories-user/${this.userSelectBusinss}`)
        .then((res) => {
          console.log(res);
          this.categoryData = res.data;
          console.log(this.categoryData);
        })
        .catch((error) => {
          console.log(error);
        });
    },
  },
};
</script>

<style>
.anifadepop {
  transition: 1s;
  animation: anifadepop;
}
@keyframes anifadepop {
  0% {
    opacity: 0;
    color: green;
    transform: translateX(200px);
  }
  100% {
    opacity: 1;
    color: oklch(37.3% 0.034 259.733);
    transform: translateX(0);
  }
}
@keyframes anifadedel {
  0% {
    opacity: 1;
  }
  100% {
    opacity: 0;
  }
}
</style>
