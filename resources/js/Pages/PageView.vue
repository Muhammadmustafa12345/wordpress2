<template>
  <div>
    <div>
      <!-- Show only if user is logged in -->
      <div
        v-if="userInformation && userInformation.name"
        class="bg-black text-white flex justify-between items-center px-4 py-2"
      >
        <!-- Left Side: Logo + Links -->
        <div class="flex items-center gap-4">
          <a href="/dashboard" class="flex items-center gap-1">
            <img class="w-5 h-5" src="/public/im/innovative.svg" alt="logo" />
            <span class="font-semibold"></span>
          </a>
          <a href="/export" class="flex items-center gap-1 hover:text-gray-300">
            <i class="fa-solid fa-house text-[13px]"></i> Home
          </a>
        </div>

        <!-- Right Side: User Info -->
        <div class="flex items-center gap-2">
          <div class="flex items-center gap-1">
            <div class="font-semibold">
              {{
                userInformation.name.charAt(0).toUpperCase() +
                userInformation.name.slice(1)
              }}
            </div>
            <div class="text-sm text-gray-300">: User details</div>
          </div>
          <button
            @click="logout"
            class="ml-3 text-red-400 hover:text-red-500"
            title="Logout"
          >
            <i class="fa-solid fa-right-from-bracket"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="w-[1200px] m-auto">
      <!-- <h1 class="text-3xl font-bold mb-4">{{ page.title }}</h1> -->

      <div>
        <div class="flex justify-between col-span-full">
          <div></div>
          <div class="flex justify-between gap-4 py-4">
            <div class="relative">
              <i class="fa-regular fa-bell"></i>
              <!-- <span
              class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex justify-center items-center cart-shoping"
              >0</span
            > -->
            </div>
            <div class="relative">
              <i class="fa-regular fa-envelope"></i>
              <!-- <span
              class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex justify-center items-center cart-shoping"
              >0</span
            > -->
            </div>
            <div class="relative">
              <a href="http://127.0.0.1:3040/add-to-cart">
                <i class="fa-solid fa-cart-arrow-down"></i
                ><span
                  v-if="cartItems != 0"
                  class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex justify-center items-center cart-shoping"
                  >{{ cartItems }}</span
                >
              </a>
            </div>
          </div>
        </div>
      </div>
      <div>
        <div v-for="(elem, index) in formElements" :key="elem.id">
          <template v-if="elem.type === 'container'">
            <div
              class="flex gap-2 p-2 m-auto"
              :style="{
                color: elem.color,
                width: elem.width,
                background: elem.backgroundColor,
              }"
            >
              <div
                v-for="(colIndex, index) in elem.columns"
                :key="index"
                class=""
                :style="{ width: 100 / elem.columns + '%', background: elem.boxbg }"
              >
                <div
                  v-for="(item, idx) in (elem.items || []).filter(
                    (i) => i.column === index
                  )"
                  :key="idx"
                  :class="['    ']"
                  class="relative"
                >
                  <div class="p-2">
                    <!-- Text and Buttons view and settings *************** -->
                    <div
                      v-if="item.type === 'text' || item.type === 'button'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        color: item.color,
                        background: item.backgroundColor || 'transparent',
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        'border-radius': item.radius + 'px',
                      }"
                    >
                      <h2 v-if="item.type === 'text'" id="main-title">
                        {{ item.content || pageSections[0].product }}
                      </h2>
                      <div
                        v-if="item.type === 'button'"
                        :style="{
                          height: item.height,
                          'text-align': item.align,
                        }"
                      >
                        <!-- Anchor Button -->
                        <a
                          v-if="item.tag === 'a'"
                          :href="item.href"
                          :target="item.target"
                          :style="{
                            display: 'inline-block',
                            background: item.backgroundColor || 'transparent',
                            color: item.color,
                            padding: '10px 20px',
                            'font-size': item.fontSize + 'px',
                            'border-radius': item.radius + 'px',
                            'text-decoration': 'none',
                            'text-align': item.align,
                            width: item.width,
                          }"
                          class="cursor-pointer"
                        >
                          {{ item.label }}
                        </a>

                        <!-- Regular Button -->
                        <button
                          v-else-if="item.buttonType == 'submit'"
                          @click="formSubmit"
                        >
                          {{ item.buttonType }}
                        </button>
                        <!-- PaymentSubmit Button  -->
                        <button
                          v-else-if="item.buttonType == 'paymentsubmit'"
                          @click="paymentSubmit"
                        >
                          {{ item.label }}
                        </button>
                        <button
                          v-else-if="item.buttonType == 'addgeneral'"
                          @click="addGeneral"
                        >
                          {{ item.label }}
                        </button>
                        <button
                          v-else
                          :type="item.buttonType || 'button'"
                          :style="{
                            background: item.backgroundColor,
                            color: item.color,
                            padding: '10px 20px',
                            'font-size': item.fontSize + 'px',
                            'border-radius': item.radius + 'px',
                            border: 'none',
                            cursor: 'pointer',
                            'text-align': item.align,
                          }"
                        >
                          {{ item.label }}
                        </button>
                      </div>
                    </div>
                    <!-- Text and Buttons  view and settings *************** -->
                    <!-- images view and settings *************** -->
                    <div v-if="item.type === 'image'">
                      <a v-if="item.href != ''" :href="item.href" class="cursor-pointer">
                        <img
                          :src="item.src"
                          :alt="item.label || 'image'"
                          :style="{
                            width: item.width,
                            height: item.height,
                            background: item.backgroundColor || 'transparent',
                            'text-align': item.align,
                            'font-size': item.fontSize + 'px',
                            'border-radius': item.radius + 'px',
                          }"
                          style="object-fit: contain"
                        />
                      </a>
                      <img
                        v-else
                        :src="item.src"
                        :alt="item.label || 'image'"
                        :style="{
                          width: item.width,
                          height: item.height,
                          background: item.backgroundColor || 'transparent',
                          'text-align': item.align,
                          'font-size': item.fontSize + 'px',
                          'border-radius': item.radius + 'px',
                        }"
                        style="object-fit: contain"
                      />
                    </div>
                    <!-- images view and settings *************** -->
                    <!-- Paragraph view and settings *************** -->
                    <div
                      v-if="item.type === 'paragraph'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        background: item.backgroundColor || 'transparent',
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        'border-radius': item.radius + 'px',
                        color: item.color,
                      }"
                    >
                      <p style="width: 100%; height: 100%">{{ item.content }}</p>
                    </div>
                    <!-- Paragraph view and settings *************** -->
                    <!-- input view and settings *************** -->
                    <div
                      v-if="item.type === 'text-display'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        color: item.color,
                      }"
                    >
                      <label for="">
                        {{ item.label }}
                        <span v-if="item.required" class="text-red-500">*</span>
                        <input
                          :type="item.inputType"
                          :placeholder="item.placeholder"
                          :required="item.required"
                          v-model="formData[item.label]"
                          name="radio"
                          :style="{
                            background: item.backgroundColor || 'transparent',
                            'border-radius': item.radius + 'px',
                          }"
                          class="w-full h-full px-2 bg-transparent border p-3 focus:outline-none"
                        />
                        <span
                          v-if="item.required && !formData[item.label]"
                          class="text-red-600 text-sm"
                        >
                          {{ item.label }} is required.
                        </span>
                      </label>
                    </div>
                    <!-- input view and settings *************** -->
                    <!-- divider view and settings *************** -->
                    <div
                      v-if="item.type === 'divider'"
                      :style="{
                        width: item.width,
                        height: item.height,
                      }"
                    >
                      <div
                        :style="{
                          background: item.backgroundColor,
                          width: item.width,
                          height: item.height,
                          float: item.align,
                        }"
                      ></div>
                    </div>
                    <!-- divider view and settings *************** -->
                    <!-- category view and settings *************** -->
                    <div
                      v-if="item.type === 'category'"
                      :style="{
                        width: item.width,
                        height: item.height,
                      }"
                    >
                      {{ item.label }}
                      <!-- {{ item.dynamicdata }}
                      {{ item.valueCategory }} -->
                      <div>
                        {{ getAllCategory(item.valueCategory) }}
                      </div>

                      <select
                        class="border p-1 py-3 w-full text-sm text-gray-700 dark:text-gray-200"
                        v-model="formData[item.label + '_' + idx]"
                      >
                        <option
                          v-for="(value, ind) in filteredCategory"
                          :value="JSON.parse(value.form_json)[item.dynamicdata]"
                          class="truncate w-60"
                        >
                          {{ JSON.parse(value.form_json)[item.dynamicdata] }}
                        </option>
                      </select>
                    </div>
                    <!-- category view and settings *************** -->
                    <!-- Meuns show live view and settings *************** -->

                    <div v-if="item.type === 'menu'" class="flex gap-4 p-3 border-b">
                      <a
                        v-for="(menuItem, idx) in item.menuitems || []"
                        :key="idx"
                        :href="
                          menuItem.business
                            ? `/${menuItem.business.business_slug}/${menuItem.slug}`
                            : `/${menuItem.slug}`
                        "
                        class="hover:underline text-blue-600"
                      >
                        {{ menuItem.title }}
                      </a>
                    </div>
                    <!-- Meuns show live view and settings *************** -->
                    <!-- price items view and settings *************** -->
                    <!-- column view and  -->
                    <div
                      v-if="item.type === 'column'"
                      :class="[item.display, item.justifyContent, item.flexDirection]"
                    >
                      <!-- Loop through column items -->
                      <div
                        v-for="(colItem, colindex) in item.colitems || []"
                        :key="colItem.id || colindex"
                      >
                        <!-- ✅ If column item is Total Price -->
                        <div
                          v-if="colItem.type === 'totalprice'"
                          class="font-bold"
                          id="TotalPrice"
                        >
                          <!-- {{
                            new Intl.NumberFormat("en-PK", {
                              style: "currency",
                              currency: "PKR",
                            }).format(
                              newitemsArr.reduce((sum, pageelm) => {
                                let formData = {};
                                try {
                                  formData = JSON.parse(pageelm.form_json || "{}");
                                } catch (e) {
                                  formData = {};
                                }

                                const targetKey = Object.keys(formData).find(
                                  (key) =>
                                    key.toLowerCase() ===
                                    (colItem.setvalue || "").toLowerCase()
                                );

                                const rawPrice = targetKey ? formData[targetKey] : 0;
                                const cleaned = String(rawPrice).replace(/[^\d.]/g, "");

                                return sum + (parseFloat(cleaned) || 0);
                              }, 0)
                            )
                          }} -->
                          <div v-if="colItem.type === 'totalprice'" class="font-bold">
                            {{
                              new Intl.NumberFormat("en-PK", {
                                style: "currency",
                                currency: "PKR",
                              }).format(totalPrice)
                            }}
                          </div>
                        </div>
                        <div v-else-if="colItem.type === 'text'">
                          {{ colItem.content || "" }}
                        </div>
                        <div v-else-if="colItem.type === 'image'">
                          <img :src="colItem.src" alt="" />
                        </div>

                        <!-- Other column items -->
                        <div v-else>{{ colItem.type }} not supported</div>
                      </div>
                    </div>

                    <!-- column view and  -->
                    <!-- loop items price items view and settings *************** -->
                    <div
                      v-if="item.type === 'viewitemsloop'"
                      class="grid gap-2"
                      :class="item.classes || ''"
                    >
                      <!-- Loop through child loop items -->
                      <div
                        v-for="(pageelm, pageelmloopIdx) in pageSections || []"
                        :key="pageelm.id || pageelmloopIdx"
                        :class="item.classesChild || ''"
                      >
                        <!-- page element content -->

                        <!-- loop through pageelm.loopsitems instead of item.loopsitems -->
                        <div
                          v-for="(loopItem, loopIdx) in item.loopsitems || []"
                          :key="loopItem.id || loopIdx"
                        >
                          <template v-if="pageSections[pageelmloopIdx]">
                            <template
                              v-if="JSON.parse(pageSections[pageelmloopIdx].form_json)"
                            >
                              <!-- Title  -->
                              <component
                                v-if="loopItem.type === 'viewtitle'"
                                :is="loopItem.defaultTag || 'div'"
                                :style="{
                                  'font-size': loopItem.fontSize,
                                  padding: loopItem.padding,

                                  'border-radius': loopItem.radius,
                                  'text-align': loopItem.align,
                                }"
                                :class="[loopItem.tailwindClasses]"
                              >
                                <span v-if="loopItem.setvalue === 'Price'">Rs : </span>
                                {{
                                  JSON.parse(pageSections[pageelmloopIdx].form_json)[
                                    loopItem.setvalue
                                  ] || loopItem.content
                                }}
                              </component>

                              <!-- Image  -->
                              <img
                                v-else-if="loopItem.type === 'viewimage'"
                                :src="
                                  JSON.parse(pageSections[pageelmloopIdx].form_json)[
                                    loopItem.setvalue
                                  ]
                                "
                                :alt="loopItem.label || 'Image'"
                                :style="{}"
                                :class="[loopItem.tailwindClasses]"
                              />

                              <!-- Button  -->
                              <div
                                v-else-if="loopItem.type === 'button'"
                                :style="{
                                  padding: loopItem.padding,

                                  cursor: 'pointer',
                                }"
                                :class="[loopItem.tailwindClasses]"
                              >
                                <button
                                  v-if="loopItem.buttonType == 'addtocart'"
                                  @click="addToCart(pageSections[pageelmloopIdx].id)"
                                >
                                  {{ loopItem.label }}
                                </button>
                              </div>

                              <div v-else>{{ loopItem.type }} not supported</div>
                            </template>
                          </template>
                        </div>
                      </div>
                      <!-- <div
                      v-for="(pageelm, pageelmloopIdx) in pageSections || []"
                      :key="pageelm.id || loopIdx"
                      :class="item.classesChild || ''"
                    >
                      <div
                        v-for="(loopItem, loopIdx) in item.loopsitems || []"
                        :key="loopItem.id"
                      ></div>
                      {{ pageelm.id }}
                      {{ loopItem }}
                      
                      <template v-if="pageSections[indexitem]">
                        <template v-if="JSON.parse(pageSections[indexitem].form_json)">
                          
                          <component
                            v-if="loopItem.type === 'viewtitle'"
                            :is="loopItem.defaultTag || 'div'"
                            :style="{
                              color: loopItem.color,
                              background: loopItem.backgroundColor,
                              'font-size': loopItem.fontSize,
                              padding: loopItem.padding,
                              margin: loopItem.margin,
                              'border-radius': loopItem.radius,
                              'text-align': loopItem.align,
                            }"
                          >
                            {{
                              JSON.parse(pageSections[indexitem].form_json)[
                                loopItem.setvalue
                              ] || loopItem.content
                            }}
                          </component>

                          
                          <img
                            v-else-if="loopItem.type === 'viewimage'"
                            :src="
                              JSON.parse(pageSections[indexitem].form_json)[
                                loopItem.setvalue
                              ]
                            "
                            :alt="loopItem.label || 'Image'"
                            :style="{
                              width: loopItem.width,
                              height: loopItem.height,
                              padding: loopItem.padding,
                              margin: loopItem.margin,
                              'border-radius': loopItem.radius,
                            }"
                          />

                          
                          <button
                            v-else-if="loopItem.type === 'button'"
                            :style="{
                              background: loopItem.backgroundColor,
                              color: loopItem.color,
                              padding: loopItem.padding,
                              margin: loopItem.margin,
                              'font-size': loopItem.fontSize,
                              'border-radius': loopItem.radius,
                              cursor: 'pointer',
                            }"
                          >
                            {{ loopItem.label }}
                          </button>

                          
                          <div v-else>{{ loopItem.type }} not supported</div>
                        </template>
                      </template>
                    </div> -->
                    </div>
                    <!-- loop items price items view and settings *************** -->
                    <!-- cart loop items price items view and settings *************** -->
                    <div
                      v-if="item.type === 'cartitemsloop'"
                      class=""
                      :class="item.classes || ''"
                    >
                      <div
                        v-for="(cartItem, cartIdx) in item.cartitems || []"
                        :key="cartItem.id || cartIdx"
                      >
                        <component
                          v-if="cartItem.type === 'totalprice' && cartIdx === 0"
                          :is="cartItem.defaultTag || 'div'"
                          :style="{
                            'font-size': cartItem.fontSize,
                            padding: cartItem.padding,
                            'border-radius': cartItem.radius,
                            'text-align': cartItem.align,
                          }"
                          :class="[cartItem.tailwindClasses]"
                          id="totalPricecart"
                        >
                          {{
                            newitemsArr.reduce((sum, pageelm, idx) => {
                              const rawPrice = JSON.parse(newitemsArr[idx].form_json)[
                                cartItem.setvalue
                              ];

                              // Clean price: remove Rs, commas, spaces
                              const cleaned = String(rawPrice).replace(/[^\d.]/g, "");

                              return sum + (parseFloat(cleaned) || 0);
                            }, 0)
                          }}
                        </component>
                      </div>

                      <!-- Loop through child loop items -->
                      <div
                        v-for="(pageelm, pageelmloopIdx) in newitemsArr || []"
                        :key="pageelm.id || pageelmloopIdx"
                        :class="[
                          item.cartitems?.some(
                            (cartItem) => cartItem.type === 'totalprice'
                          )
                            ? '' // skip border if any child is totalprice
                            : item.classesChild,
                        ]"
                        class="relative"
                      >
                        <!-- page element content -->

                        <!-- loop through pageelm.loopsitems instead of item.loopsitems -->
                        <div
                          v-for="(cartItem, cartIdx) in item.cartitems || []"
                          :key="cartItem.id || cartIdx"
                        >
                          <template v-if="newitemsArr[pageelmloopIdx]">
                            <template
                              v-if="JSON.parse(newitemsArr[pageelmloopIdx].form_json)"
                            >
                              <!-- Title  -->
                              <component
                                v-if="cartItem.type === 'viewtitle'"
                                :is="cartItem.defaultTag || 'div'"
                                :style="{
                                  'font-size': cartItem.fontSize,
                                  padding: cartItem.padding,

                                  'border-radius': cartItem.radius,
                                  'text-align': cartItem.align,
                                }"
                                :class="[cartItem.tailwindClasses]"
                              >
                                <span v-if="cartItem.setvalue === 'Price'">Rs :</span>
                                {{
                                  JSON.parse(newitemsArr[pageelmloopIdx].form_json)[
                                    cartItem.setvalue
                                  ] || cartItem.content
                                }}
                              </component>
                              <component v-else-if="cartItem.type === 'totalprice'">
                              </component>

                              <!-- Image  -->
                              <img
                                v-else-if="cartItem.type === 'viewimage'"
                                :src="
                                  JSON.parse(newitemsArr[pageelmloopIdx].form_json)[
                                    cartItem.setvalue
                                  ]
                                "
                                :alt="cartItem.label || 'Image'"
                                :style="{
                                  height: cartItem.height,
                                  padding: cartItem.padding,
                                  margin: cartItem.margin,
                                  'border-radius': cartItem.radius,
                                }"
                                :class="[cartItem.tailwindClasses]"
                              />
                              <div
                                v-else-if="cartItem.type === 'quantity'"
                                :is="cartItem.defaultTag || 'div'"
                                :style="{
                                  'font-size': cartItem.fontSize,
                                  padding: cartItem.padding,
                                  'border-radius': cartItem.radius,
                                  'text-align': cartItem.align,
                                }"
                                :class="[cartItem.tailwindClasses]"
                                class="flex gap-2 items-center justify-between"
                              >
                                <div class="flex gap-2 items-center">
                                  <span class="font-medium">
                                    {{ cartItem.label || "Quantity" }}
                                  </span>

                                  <!-- Decrease -->
                                  <button
                                    @click="itemsCountSub(pageelmloopIdx)"
                                    :disabled="itemsCount[pageelmloopIdx] <= 1"
                                    class="w-6 h-6 flex items-center justify-center bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                  >
                                    –
                                  </button>

                                  <!-- Input -->
                                  <input
                                    type="number"
                                    v-model.number="itemsCount[pageelmloopIdx]"
                                    min="1"
                                    max="10"
                                    class="w-16 text-center quantity border rounded"
                                    disabled
                                  />

                                  <!-- Increase -->
                                  <button
                                    @click="itemsCountPlus(pageelmloopIdx)"
                                    :disabled="itemsCount[pageelmloopIdx] >= 10"
                                    class="w-6 h-6 flex items-center justify-center bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                  >
                                    +
                                  </button>
                                </div>
                                <div>
                                  :
                                  {{
                                    (Number(
                                      JSON.parse(newitemsArr[pageelmloopIdx].form_json)[
                                        cartItem.setvalue
                                      ]
                                    ) || 0) * (itemsCount[pageelmloopIdx] || 0)
                                  }}
                                </div>
                              </div>

                              <!-- Button  -->
                              <div
                                v-else-if="cartItem.type === 'button'"
                                :style="{
                                  padding: cartItem.padding,

                                  cursor: 'pointer',
                                }"
                                :class="[cartItem.tailwindClasses]"
                              >
                                <button
                                  v-if="cartItem.buttonType == 'addtocart'"
                                  @click="addToCart(newitemsArr[pageelmloopIdx].id)"
                                >
                                  {{ cartItem.label }}
                                </button>
                                <button v-else>{{ cartItem.label }}</button>
                              </div>

                              <div v-else>{{ cartItem.type }} not supported</div>
                            </template>
                          </template>
                        </div>
                        <div
                          v-if="
                            !(item.cartitems || []).some((ci) => ci.type === 'totalprice')
                          "
                          class="absolute top-2 right-3"
                        >
                          <button
                            class="bg-red-500 hover:bg-red-600 text-white text-xs px-2 py-1 rounded shadow-md"
                            @click="removeCartitem(pageelm.id)"
                          >
                            ✕
                          </button>
                        </div>
                      </div>
                    </div>
                    <!-- cart items price items view and settings *************** -->
                  </div>
                </div>
              </div>
            </div>
          </template>
          <div v-if="elem.columns"></div>

          <div v-for="(item, index) in elem.items" :key="item.id">
            <div></div>
          </div>
        </div>
      </div>

      <div v-if="actionsButton">
        <a :href="actionsButton.gotopage">{{ actionsButton.gotopage }}</a>
      </div>

      <!-- Render HTML -->
      <!-- <div ref="htmlContainer"></div> -->
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { Cpu } from "lucide-vue-next";
import { toast } from "vue3-toastify";
import "vue3-toastify/dist/index.css";

export default {
  data() {
    return {
      page: {
        title: "",
        content: "",
      },
      formElements: [],
      actionsButton: [],
      formData: {},
      headingText: "",
      businessId: "",
      businessIdgetData: [],
      selectedBusinessId: null,
      pageSections: [],
      pageSlugView: "",
      indexitem: "",
      addToCartArr: [],
      cartItems: 0,
      newitemsArr: [],
      businessSlugPayments: "",
      slugPayments: "",
      pageTitleSave: "",
      userInformation: [],
      itemsCount: {},
      filteredCategory: [],
    };
  },
  async created() {
    const business = this.$route.params.business;
    this.businessSlugPayments = business;
    const slug = this.$route.params.slug;
    this.slugPayments = slug;
    const token = localStorage.getItem("token");

    try {
      const response = await axios.get(`/api/inno/${business}/${slug}`, {
        headers: { Authorization: `Bearer ${token}` },
      });
      const data = response.data.data;
      this.pageDataReqTitle(data.page_id);
      if (!data) throw new Error("Invalid data");

      // Save business + page IDs
      this.businessId = data.business_id;
      this.pageId = data.page_id;

      // Parse fields JSON safely
      this.formElements = Array.isArray(data.fields)
        ? data.fields
        : JSON.parse(data.fields ?? "[]");

      this.getstepsActions(this.formElements); // <-- your logic

      console.log("Loaded formElements:", this.formElements);
    } catch (error) {
      console.error("Failed to load business page data:", error);
      this.formElements = [];
      this.page = {
        title: "Page not found",
        content: "<p>The page you are looking for does not exist.</p>",
      };
    }

    const fullUrl = window.location.href;
    console.log("Full URL:", fullUrl);
    const pageSlug = this.$route.params.slug;
    this.pageSlugView = pageSlug;

    const savedItems = JSON.parse(localStorage.getItem("cartItems")) || [];
    this.addToCartArr = savedItems;
    this.cartItems = savedItems.length;

    this.businessesgetReq(business);

    axios
      .get("/api/user-name")
      .then((res) => {
        this.userInformation = res.data;
      })
      .catch((error) => {
        console.log(error);
      });
  },
  computed: {
    totalPrice() {
      return this.newitemsArr.reduce((sum, product, index) => {
        let formData = {};
        try {
          formData = JSON.parse(product.form_json || "{}");
        } catch (e) {
          formData = {};
        }

        // find the price field
        const targetKey = Object.keys(formData).find(
          (key) => key.toLowerCase() === "price" // 👈 or use colItem.setvalue dynamically
        );

        const rawPrice = targetKey ? formData[targetKey] : 0;
        const cleaned = String(rawPrice).replace(/[^\d.]/g, ""); // remove PKR, commas, etc.
        const price = parseFloat(cleaned) || 0;

        // multiply by quantity
        const qty = this.itemsCount[index] || 1;

        return sum + price * qty;
      }, 0);
    },
  },
  mounted() {},
  methods: {
    async pageDataReq(event) {
      const selectedPageId = this.page.id; // Use directly from data
      if (!selectedPageId) return;
      this.formElements = "";
      try {
        const res = await axios.get(`/api/get-page-data/${selectedPageId}`);
        console.log("ddd", res.data.data.fields);
        let parsedFields = res.data.data.fields;
        this.businessId = res.data.data.business_id;

        this.formElements = Array.isArray(parsedFields) ? parsedFields : [];
        this.getstepsActions(this.formElements);
      } catch (err) {
        console.error("Error fetching links:", err);
        this.formElements = []; // fallback
      }

      // You can now make an API call or update state
    },
    async pageDataReqTitle(event) {
      try {
        const res = await axios.get(`/api/page-title/${event}`);
        this.pageTitleSave = res.data.data[0].title;
      } catch (err) {
        console.error("Error fetching links:", err);
      }

      // You can now make an API call or update state
    },
    async getstepsActions(elem) {
      for (const e of elem) {
        if (e.type === "button" || e.type === "text") {
          console.log("Fetching for ID:", e.id);
          try {
            const response = await axios.get(`/api/get-steps-action/${e.id}`);
            console.log("Action for", e.id, "=>", response.data);
            // Do something with the response if needed, e.g., save it:
            this.actionsButton = JSON.parse(response.data.data);
          } catch (error) {
            console.error("Failed to fetch action for ID:", e.id, error);
          }
        }
      }
    },

    // goToSinglePage() {
    //   this.$router.push({
    //     name: "SinglePage",
    //     query: {
    //       data: JSON.stringify(this.formData),
    //       title: headingText,
    //     },
    //   });
    // },

    formSubmit(e) {
      e.preventDefault(); // Prevent the default form submission
      // Validate required fields
      const missingFields = this.formElements[0].items.filter(
        (field) => field.required && !this.formData[field.label]
      );

      if (missingFields.length > 0) {
        toast.error(`Please fill all required fields.`);
        return; // ⛔ Stop submission
      }

      this.$nextTick(() => {
        // Get the heading text after DOM updates
        const headingTextval =
          document.getElementById("main-title")?.textContent.trim() || "";
        this.headingText = headingTextval;

        axios
          .post("/api/submit-form", {
            businessId: this.businessId,
            formData: this.formData,
            pageTitle: this.pageTitleSave,
            pageSlug: this.slugPayments,
          })
          .then((response) => {
            console.log("Success:", response.data);
            toast.success(response.data.message);
            this.formData = {};
          })
          .catch((error) => {
            console.error("Error:", error.response?.data || error.message);
          });
      });
    },
    async businessesgetReq(business_slug) {
      try {
        const res = await axios.get(`/api/businesses/${business_slug}`);
        this.businessIdgetData = res.data; // correctly assign the response data
        console.log(res.data[0].id);
        this.getAllProdect(res.data[0].id);
      } catch (error) {
        console.error("Error fetching businesses:", error);
      }
    },
    getAllProdect(business_id) {
      console.log(business_id);
      // if (!this.selectedBusinessId) {
      //   console.warn("No business selected");
      //   return;
      // }

      axios
        .get(`/api/get-prodect/${business_id}`)
        .then((response) => {
          console.log("Product data:", response.data);
          this.products = response.data; // or however you want to store it
          this.pageSections = response.data;

          this.newitemsArr = this.pageSections.filter((product) =>
            this.addToCartArr.includes(product.id)
          );
          this.getAllSelectedCarts();
          console.log("addtocart", this.newitemsArr);
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },

    addToCart(itemId) {
      if (!this.addToCartArr.includes(itemId)) {
        this.addToCartArr.push(itemId);
        localStorage.setItem("cartItems", JSON.stringify(this.addToCartArr)); // ✅ store array
        toast.success("Add to Cart Successful ");
      } else {
        toast.success("Already you have this product");
      }
      console.log(this.addToCartArr);
      this.cartItems = this.addToCartArr.length;
    },

    // Delete item form Add to cart page or cart remove item
    removeCartitem(itemId) {
      console.log(itemId);
      // Remove from the displayed cart list
      this.newitemsArr = this.newitemsArr.filter((item) => item.id !== itemId);

      // Remove from the cart ID list
      this.addToCartArr = this.addToCartArr.filter((id) => id !== itemId);

      // Save updated cart to localStorage
      localStorage.setItem("cartItems", JSON.stringify(this.addToCartArr));
      // this.updateCartItems();
      // this.cartSummaryPayment();
    },
    paymentSubmit(e) {
      e.preventDefault(); // Prevent the default form submission
      // Validate required fields
      const missingFields = this.formElements[0].items.filter(
        (field) => field.required && !this.formData[field.label]
      );

      if (missingFields.length > 0) {
        toast.error(`Please fill all required fields.`);
        return; // ⛔ Stop submission
      }

      this.$nextTick(() => {
        // Get the heading text after DOM updates
        const headingTextval =
          document.getElementById("main-title")?.textContent.trim() || "";
        this.headingText = headingTextval;
        const totalPrice =
          document.getElementById("TotalPrice")?.textContent.trim() || "";
        const totalPriceCart =
          document.getElementById("totalPricecart")?.textContent.trim() || "";
        const business = this.$route.params.business;
        const finalPrice = totalPrice || totalPriceCart || "";
        const slug = this.$route.params.slug;
        console.log(this.formData, totalPrice, this.addToCartArr);

        axios
          .post("/api/submit-payment", {
            payment_user: this.formData,
            pageTitle: business + "/" + slug,
            payment_price: finalPrice,
            payment_products: this.addToCartArr,
            business_slug: this.businessSlugPayments,
            business_id: this.businessId,
            quantity: this.itemsCount,
          })
          .then((response) => {
            console.log("Success:", response.data);
            toast.success(response.data.message);
            this.formData = {};
          })
          .catch((error) => {
            console.error("Error:", error.response?.data || error.message);
          });
      });
    },
    getAllSelectedCarts() {
      this.itemsCount = {}; // reset as object
      this.newitemsArr.forEach((elm, ind) => {
        this.itemsCount[ind] = elm.quantity || 1; // default 1 if no quantity
      });
      console.log(this.itemsCount);
    },
    itemsCountPlus(productIdx) {
      this.itemsCount[productIdx]++;
    },
    itemsCountSub(productIdx) {
      this.itemsCount[productIdx]--;
    },
    getAllCategory(title) {
      this.filteredCategory = this.pageSections.filter(
        (section) => section.title === title
      );
    },
  },
};
</script>
