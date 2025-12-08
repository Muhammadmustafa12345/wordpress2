<template>
  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="sidebar bg-white w-64 border-r border-gray-200 flex flex-col">
      <div class="p-4 border-b border-gray-200">
        <h1 class="text-xl font-bold text-blue-600 flex items-center">
          <i data-feather="zap" class="mr-2"></i> China Deepsite POS
        </h1>
      </div>
      <div class="flex-1 overflow-y-auto">
        <nav class="mt-6">
          <div class="px-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
              Main
            </p>
          </div>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 active-nav-item">
            <i data-feather="home" class="w-5 h-5 mr-3"></i>
            Dashboard
          </a>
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
            <p class="text-sm font-medium text-gray-900">China Deepsite User</p>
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
                  <i data-feather="alert-triangle" class="w-4 h-4 mr-1"></i> Items low in
                  stock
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
              </div>
            </div>
            <canvas id="salesChart" height="250"></canvas>
          </div>
          <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Selling Products</h3>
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
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Recent Transactions</h3>
            <button class="text-sm text-blue-600 hover:text-blue-800">View All</button>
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
                <tr>
                  <td
                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                  >
                    #INV-2023-001
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    Sarah Johnson
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    10 min ago
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    $245.00
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"
                      >Completed</span
                    >
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <button class="text-blue-600 hover:text-blue-900">
                      <i data-feather="eye" class="w-4 h-4"></i>
                    </button>
                  </td>
                </tr>
                <tr>
                  <td
                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                  >
                    #INV-2023-002
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    Michael Brown
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    25 min ago
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    $189.50
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"
                      >Completed</span
                    >
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <button class="text-blue-600 hover:text-blue-900">
                      <i data-feather="eye" class="w-4 h-4"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>
