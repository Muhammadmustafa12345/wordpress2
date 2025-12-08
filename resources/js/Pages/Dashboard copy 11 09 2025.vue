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
                  <h3 class="text-2xl font-bold text-gray-800 mt-1">$4,520</h3>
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
                  <h3 class="text-2xl font-bold text-gray-800 mt-1">156</h3>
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
                  <button class="px-3 py-1 text-xs bg-blue-50 text-blue-600 rounded-md">
                    Weekly
                  </button>
                  <button
                    class="px-3 py-1 text-xs bg-white text-gray-600 border border-gray-300 rounded-md"
                  >
                    Monthly
                  </button>
                  <button
                    class="px-3 py-1 text-xs bg-white text-gray-600 border border-gray-300 rounded-md"
                  >
                    Yearly
                  </button>
                  <button
                    class="px-3 py-1 text-xs bg-white text-gray-600 border border-gray-300 rounded-md"
                  >
                    <i data-feather="settings" class="w-4 h-4"></i>
                  </button>
                </div>
              </div>
              <canvas id="salesChart" height="250"></canvas>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
              <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Top Selling Products
              </h3>
              <div class="space-y-4">
                <div class="flex items-center">
                  <img
                    src="http://static.photos/retail/200x200/1"
                    class="w-12 h-12 rounded-md object-cover"
                    alt="Product"
                  />
                  <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-800">Premium Headphones</p>
                    <p class="text-xs text-gray-500">Electronics</p>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-medium text-gray-800">$12,450</p>
                    <p class="text-xs text-green-500">+24%</p>
                  </div>
                </div>
                <div class="flex items-center">
                  <img
                    src="http://static.photos/retail/200x200/2"
                    class="w-12 h-12 rounded-md object-cover"
                    alt="Product"
                  />
                  <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-800">Wireless Charger</p>
                    <p class="text-xs text-gray-500">Accessories</p>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-medium text-gray-800">$8,720</p>
                    <p class="text-xs text-green-500">+18%</p>
                  </div>
                </div>
                <div class="flex items-center">
                  <img
                    src="http://static.photos/retail/200x200/3"
                    class="w-12 h-12 rounded-md object-cover"
                    alt="Product"
                  />
                  <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-800">Smart Watch</p>
                    <p class="text-xs text-gray-500">Wearables</p>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-medium text-gray-800">$7,890</p>
                    <p class="text-xs text-green-500">+12%</p>
                  </div>
                </div>
                <div class="flex items-center">
                  <img
                    src="http://static.photos/retail/200x200/4"
                    class="w-12 h-12 rounded-md object-cover"
                    alt="Product"
                  />
                  <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-800">Bluetooth Speaker</p>
                    <p class="text-xs text-gray-500">Audio</p>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-medium text-gray-800">$6,540</p>
                    <p class="text-xs text-red-500">-4%</p>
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
                <h3 class="text-lg font-semibold text-gray-800">Recent Transactions</h3>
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
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Order ID
                        <div
                          class="cursor-pointer hover:text-red-500"
                          title="Layout Settings"
                        >
                          <i data-feather="settings" class="w-4 h-4 mr-4"></i>
                        </div>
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
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Order ID
                      </th>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Order ID

                        <div class="">
                          <p class="font-bold text-lg text-blue-600">
                            <input type="text" placeholder="Business Name" />
                          </p>
                          <p class="text-sm text-gray-500">Quantity</p>
                        </div>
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
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                      >
                        Order ID
                        <div
                          class="cursor-pointer hover:text-red-500"
                          title="Layout Settings"
                        >
                          <i data-feather="settings" class="w-4 h-4 mr-4"></i>
                        </div>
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
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="form in SubmitedPayments" :key="form.id">
                      <td
                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                      >
                        {{ form.id }}
                      </td>
                      <td
                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                      >
                        <!-- {{ form.payment_products }} -->
                        <div
                          v-for="(item, index) in form.product_titles"
                          :key="index"
                          class="p-2"
                        >
                          <p class="font-bold text-lg text-blue-600">
                            {{ JSON.parse(item)["Product Title"].slice(0, 10)
                            }}{{
                              JSON.parse(item)["Product Title"].length > 10 ? "..." : ""
                            }}
                          </p>
                          <p class="text-sm text-gray-500">
                            Price: {{ JSON.parse(item)["Price"] }} | Quantity:
                            {{ JSON.parse(item)["Quantity"] }}
                          </p>
                        </div>
                      </td>
                      <td
                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                      >
                        Dummy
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
                      <td
                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                      >
                        {{ form.quantity }}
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
  </div>
</template>
<script setup>
import { onMounted, onUpdated } from "vue";
import feather from "feather-icons";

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
    this.showPayments();
  },
  mounted() {
    this.getAllLinks();
    this.getAllBusiness();
    const saved = localStorage.getItem("backendpages");
    if (saved) {
      this.addProuctMenu = JSON.parse(saved);
    }
  },
  methods: {
    // payment show and delete
    showPayments() {
      axios
        .get("/api/payments")
        .then((res) => {
          console.log("Form data:", res.data); // debugging
          this.SubmitedPayments = res.data.forms; // store in data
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
      console.log(tab);
      this.activeTab = tab;
    },

    // Get all Links or Pages show on top side on the screen
    async getAllLinks() {
      try {
        const res = await axios.get("/api/get-all-links");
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
      console.log("save");
    },
    showSettingsBox() {
      this.settingBox = true;
    },
    cancelSettingsSubmitedData() {
      this.settingBox = false;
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
