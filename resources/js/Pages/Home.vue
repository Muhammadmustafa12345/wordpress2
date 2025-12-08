<template>
  <div class="font-sans antialiased text-gray-800">
    <!-- Header -->
    <header class="fixed w-full bg-white shadow-sm z-50">
      <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <a href="/" class="flex items-center text-black"
              ><img
                src="/public/im/innovative.svg"
                alt="innovative designers"
                class="w-10"
              />
              Innovative POS
            </a>
          </div>
          <nav class="hidden md:flex space-x-8">
            <a href="#" class="text-indigo-600 font-medium">Home</a>
            <a href="#about" class="text-gray-600 hover:text-indigo-600 transition"
              >About</a
            >
            <a href="#services" class="text-gray-600 hover:text-indigo-600 transition"
              >Services</a
            >
            <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition"
              >Pricing</a
            >
            <a href="#testimonials" class="text-gray-600 hover:text-indigo-600 transition"
              >Testimonials</a
            >
          </nav>
          <button class="md:hidden focus:outline-none">
            <i data-feather="menu"></i>
          </button>
          <button
            class="hidden md:block bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition"
          >
            Contact Us
          </button>
        </div>
      </div>
    </header>

    <!-- Hero Section -->
    <section id="hero" class="hero-gradient pt-32 pb-32 text-white">
      <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row items-center">
          <div class="md:w-1/2 mb-12 md:mb-0" data-aos="fade-right">
            <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
              Start Your Own Online Success Story
            </h1>
            <p class="text-xl mb-8 opacity-90 max-w-lg">
              Engaging content for websites, blogs, and brands—crafted to connect with
              your audience and grow your business
            </p>
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
              <button
                class="bg-white text-orange-600 px-8 py-4 rounded-full font-bold hover:bg-gray-100 transition transform hover:scale-105"
              >
                Get Started Today
              </button>
              <button
                class="border-2 border-white px-8 py-4 rounded-full font-bold hover:bg-white hover:text-orange-600 transition transform hover:scale-105"
              >
                Explore Our Work
              </button>
            </div>
            <div class="mt-10 flex items-center space-x-6">
              <div class="flex items-center">
                <i data-feather="award" class="w-6 h-6 mr-2"></i>
                <span>9+ Years Experience</span>
              </div>
              <div class="flex items-center">
                <i data-feather="users" class="w-6 h-6 mr-2"></i>
                <span>100+ Happy Clients</span>
              </div>
            </div>
          </div>
          <div class="md:w-1/2" data-aos="fade-left">
            <div class="relative">
              <img
                src="http://static.photos/technology/1200x630/10"
                alt="Digital Solutions"
                class="rounded-xl shadow-2xl border-8 border-white/20"
              />
              <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-lg">
                <div class="text-orange-600 font-bold text-xl">15+</div>
                <div class="text-gray-800">Industry Awards</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 secondary-bg text-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-3xl font-bold mb-4">Our Story & Values</h2>
          <div class="w-20 h-1 bg-orange-500 mx-auto"></div>
        </div>
        <div class="flex flex-col md:flex-row items-center">
          <div class="md:w-1/2 mb-12 md:mb-0" data-aos="fade-right">
            <div class="relative">
              <img
                src="http://static.photos/office/1024x576/15"
                alt="Our Team"
                class="rounded-xl shadow-2xl"
              />
              <div class="absolute -bottom-6 -right-6 bg-orange-500 p-6 rounded-xl">
                <div class="text-4xl font-bold">9+</div>
                <div class="text-white">Years in Business</div>
              </div>
            </div>
          </div>
          <div class="md:w-1/2 md:pl-12" data-aos="fade-left">
            <h3 class="text-2xl font-bold mb-6">
              Driving Digital Transformation Since 2016
            </h3>
            <p class="text-gray-300 mb-6">
              INNOVATIVE DESIGNERS was established on 1st Jan 2016. In our short lifetime,
              we’ve grown from a small startup to become an established website design,
              web development and graphics design firm. Our successful growth can be put
              down to our extensive experience in the commercial web industry and our
              strong focus on production. Every member of the INNOVATIVE DESIGNERS team
              comes from a design or development (coding) background – you won’t find a
              room full of sales and marketing people here. We’re a small, versatile
              production team driven by a love of clean, creative, user-friendly design
              and beautiful code work. We hold ourselves to the highest level of service,
              strong communication, and hard work.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-20 bg-gray-50">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-3xl font-bold mb-4">Our Services</h2>
          <div class="w-20 h-1 bg-orange-500 mx-auto"></div>
        </div>
        <div class="grid md:grid-cols-3 gap-12">
          <div
            class="service-card bg-white p-8 rounded-xl shadow-md text-center hover:shadow-xl transition"
            data-aos="fade-up"
          >
            <i
              data-feather="monitor"
              class="service-icon text-orange-500 w-12 h-12 mx-auto mb-6"
            ></i>
            <h3 class="text-xl font-bold mb-4">Web Development</h3>
            <p class="text-gray-600">
              Custom websites and web apps designed for performance, scalability, and user
              experience.
            </p>
          </div>
          <div
            class="service-card bg-white p-8 rounded-xl shadow-md text-center hover:shadow-xl transition"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <i
              data-feather="smartphone"
              class="service-icon text-orange-500 w-12 h-12 mx-auto mb-6"
            ></i>
            <h3 class="text-xl font-bold mb-4">Mobile Apps</h3>
            <p class="text-gray-600">
              iOS and Android apps built with the latest frameworks and best practices.
            </p>
          </div>
          <div
            class="service-card bg-white p-8 rounded-xl shadow-md text-center hover:shadow-xl transition"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <i
              data-feather="bar-chart-2"
              class="service-icon text-orange-500 w-12 h-12 mx-auto mb-6"
            ></i>
            <h3 class="text-xl font-bold mb-4">Digital Marketing</h3>
            <p class="text-gray-600">
              SEO, PPC, and social media campaigns that drive traffic and convert leads
              into customers.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-3xl font-bold mb-4">Pricing Plans</h2>
          <div class="w-20 h-1 bg-orange-500 mx-auto"></div>
        </div>
        <div class="grid md:grid-cols-3 gap-12">
          <div
            class="p-8 rounded-xl shadow-md border hover:shadow-xl transition"
            data-aos="fade-up"
          >
            <h3 class="text-xl font-bold mb-4">Starter</h3>
            <p class="text-gray-600 mb-6">Perfect for small businesses</p>
            <div class="text-4xl font-bold mb-6">$Free</div>
            <ul class="text-gray-600 mb-6 space-y-2">
              <li>Basic Website</li>
              <li>3 Pages</li>
              <li>Email Support</li>
            </ul>
            <button
              class="bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition"
            >
              Choose Plan
            </button>
          </div>
          <div
            class="p-8 rounded-xl shadow-md border-2 border-indigo-600 hover:shadow-xl transition transform scale-105"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <h3 class="text-xl font-bold mb-4">Professional</h3>
            <p class="text-gray-600 mb-6">Ideal for growing companies</p>
            <div class="text-4xl font-bold mb-6">$99</div>
            <ul class="text-gray-600 mb-6 space-y-2">
              <li>Advanced Website</li>
              <li>10 Pages</li>
              <li>Priority Support</li>
            </ul>
            <button
              class="bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition"
            >
              Choose Plan
            </button>
          </div>
          <div
            class="p-8 rounded-xl shadow-md border hover:shadow-xl transition"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <h3 class="text-xl font-bold mb-4">Enterprise</h3>
            <p class="text-gray-600 mb-6">Custom solutions for large businesses</p>
            <div class="text-4xl font-bold mb-6">$999</div>
            <ul class="text-gray-600 mb-6 space-y-2">
              <li>Fully Custom</li>
              <li>Unlimited Pages</li>
              <li>Dedicated Support</li>
            </ul>
            <button
              class="bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition"
            >
              Choose Plan
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-20 bg-gray-50">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-3xl font-bold mb-4">What Our Clients Say</h2>
          <div class="w-20 h-1 bg-orange-500 mx-auto"></div>
        </div>
        <div class="grid md:grid-cols-3 gap-12">
          <div
            class="testimonial-card bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition"
            data-aos="fade-up"
          >
            <p class="text-gray-600 mb-6">
              "Pos Agency transformed our online presence. We've seen a 200% increase in
              traffic and conversions."
            </p>
            <div class="flex items-center">
              <img
                src="http://static.photos/people/200x200/5"
                alt="Client 1"
                class="w-12 h-12 rounded-full mr-4"
              />
              <div>
                <div class="font-bold">Sarah Johnson</div>
                <div class="text-gray-500 text-sm">Marketing Director</div>
              </div>
            </div>
          </div>
          <div
            class="testimonial-card bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <p class="text-gray-600 mb-6">
              "Their team delivered an amazing mobile app that exceeded our expectations.
              Highly recommended!"
            </p>
            <div class="flex items-center">
              <img
                src="http://static.photos/people/200x200/8"
                alt="Client 2"
                class="w-12 h-12 rounded-full mr-4"
              />
              <div>
                <div class="font-bold">Michael Chen</div>
                <div class="text-gray-500 text-sm">Startup Founder</div>
              </div>
            </div>
          </div>
          <div
            class="testimonial-card bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <p class="text-gray-600 mb-6">
              "Professional, creative, and results-driven. Pos Agency is our go-to digital
              partner."
            </p>
            <div class="flex items-center">
              <img
                src="http://static.photos/people/200x200/12"
                alt="Client 3"
                class="w-12 h-12 rounded-full mr-4"
              />
              <div>
                <div class="font-bold">Emma Davis</div>
                <div class="text-gray-500 text-sm">E-commerce Manager</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 secondary-bg text-white">
      <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center">
          <div class="flex items-center mb-6 md:mb-0">
            <a href="/" class="flex items-center text-white"
              ><img
                src="/public/im/innovative.svg"
                alt="innovative designers"
                class="w-10"
              />
              &nbsp; Innovative POS
            </a>
          </div>
          <div class="flex space-x-6 mb-6 md:mb-0">
            <a href="#" class="hover:text-orange-500">Home</a>
            <a href="#about" class="hover:text-orange-500">About</a>
            <a href="#services" class="hover:text-orange-500">Services</a>
            <a href="#pricing" class="hover:text-orange-500">Pricing</a>
            <a href="#testimonials" class="hover:text-orange-500">Testimonials</a>
          </div>
          <div class="flex space-x-4">
            <a href="#"
              ><i data-feather="facebook" class="w-5 h-5 hover:text-orange-500"></i
            ></a>
            <a href="#"
              ><i data-feather="twitter" class="w-5 h-5 hover:text-orange-500"></i
            ></a>
            <a href="#"
              ><i data-feather="instagram" class="w-5 h-5 hover:text-orange-500"></i
            ></a>
          </div>
        </div>
        <div class="text-center mt-8 text-gray-400 text-sm">
          © 2025 Pos Agency. All rights reserved.
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";
import feather from "feather-icons";

onMounted(() => {
  AOS.init({ duration: 1000 });
  feather.replace();
});
</script>

<style scoped>
.hero-gradient {
  background: linear-gradient(
    135deg,
    rgba(255, 124, 29, 1) 0%,
    rgba(255, 124, 29, 0.9) 100%
  );
}
.secondary-bg {
  background-color: rgb(37 52 79);
}
.testimonial-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
.service-card:hover .service-icon {
  transform: scale(1.1);
}
</style>
