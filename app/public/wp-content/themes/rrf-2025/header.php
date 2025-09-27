<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset') ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?> | <?php bloginfo('description') ?></title>

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <body class="font-montserrat">
    <!-- MAIN AREA -->
    <div class="bg-[url(https://i.postimg.cc/43TFNvB2/background.png)] bg-cover bg-center bg-no-repeat font-montserrat">
      <!-- HEADER -->
      <header class="py-10">
        <div class="container mx-auto px-8 xl:w-[1114px]">
          <div class="flex items-center justify-between">
            <div class="flex w-1/2">
              <div class="w-3/7">
                <a href="#" class="inline-block leading-[32px]">
                  <img src="https://i.postimg.cc/j2rQQHTj/Divestic.png" alt="" />
                </a>
              </div>
              <!-- DESKTOP BAR -->
              <nav class="hidden lg:block w-4/7">
                <ul class="flex space-x-[21px] leading-[24px] tracking-[0.2px]">
                  <li><a href="#" class="text-sm font-semibold text-[#737373] hover:text-black">Home</a></li>
                  <li><a href="#" class="text-sm font-semibold text-[#737373] hover:text-black">Product</a></li>
                  <li><a href="#" class="text-sm font-semibold text-[#737373] hover:text-black">Pricing</a></li>
                  <li><a href="#" class="text-sm font-semibold text-[#737373] hover:text-black">Contact</a></li>
                </ul>
              </nav>
            </div>
            <div class="flex w-1/2 items-center justify-end">
              <!-- MOBILE BAR -->
              <div class="lg:hidden">
                <ul class="flex space-x-6 items-center mr-6">
                  <li>
                    <a href="#">
                      <svg width="24.000000" height="23.999512" viewBox="0 0 24 23.9995" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path id="vector" d="M17.19 15.47L23.64 21.93C23.87 22.16 24 22.46 24 22.78C23.99 23.11 23.87 23.41 23.64 23.64C23.41 23.87 23.11 23.99 22.78 23.99C22.46 23.99 22.16 23.87 21.93 23.64L15.47 17.18C13.54 18.68 11.12 19.38 8.69 19.15C6.26 18.92 4.01 17.77 2.39 15.94C0.78 14.11 -0.08 11.73 0 9.29C0.08 6.85 1.08 4.53 2.81 2.81C4.53 1.08 6.85 0.08 9.29 0C11.73 -0.08 14.11 0.78 15.94 2.39C17.77 4.01 18.92 6.26 19.15 8.69C19.38 11.12 18.68 13.54 17.18 15.47L17.19 15.47ZM9.6 16.79C11.5 16.79 13.34 16.04 14.69 14.68C16.04 13.33 16.8 11.5 16.8 9.59C16.8 7.68 16.04 5.85 14.69 4.5C13.34 3.15 11.5 2.39 9.6 2.39C7.69 2.39 5.85 3.15 4.5 4.5C3.15 5.85 2.4 7.68 2.4 9.59C2.4 11.5 3.15 13.33 4.5 14.68C5.85 16.04 7.69 16.79 9.6 16.79Z" fill="#737373" fill-opacity="1.000000" fill-rule="evenodd"/>
                      </svg>
                    </a>
                  </li>
    
                  <li>
                    <a href="#">
                      <svg width="23.219604" height="22.400391" viewBox="0 0 23.2196 22.4004" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path id="Vector" d="M9.59 20.8C9.59 21.68 8.88 22.4 8 22.4C7.11 22.4 6.4 21.68 6.4 20.8C6.4 19.91 7.11 19.2 8 19.2C8.88 19.2 9.59 19.91 9.59 20.8Z" fill="#737373" fill-opacity="1.000000" fill-rule="evenodd"/>
                        <path id="Vector" d="M20.79 20.8C20.79 21.68 20.08 22.4 19.2 22.4C18.31 22.4 17.6 21.68 17.6 20.8C17.6 19.91 18.31 19.2 19.2 19.2C20.08 19.2 20.79 19.91 20.79 20.8Z" fill="#737373" fill-opacity="1.000000" fill-rule="evenodd"/>
                        <path id="Vector" d="M22.4 4L4.65 4L4 0.64C3.96 0.45 3.86 0.29 3.71 0.17C3.56 0.05 3.38 -0.01 3.19 0L0 0L0 1.6L2.54 1.6L5.59 16.95C5.63 17.14 5.73 17.3 5.88 17.42C6.03 17.54 6.21 17.6 6.4 17.6L20.8 17.6L20.8 16L7.05 16L6.4 12.8L20.8 12.8C20.98 12.8 21.16 12.74 21.31 12.63C21.45 12.51 21.55 12.35 21.6 12.17L23.2 4.97C23.22 4.85 23.22 4.73 23.19 4.61C23.17 4.49 23.11 4.38 23.03 4.29C22.96 4.19 22.86 4.12 22.75 4.07C22.64 4.02 22.52 3.99 22.4 4ZM20.16 11.2L6.09 11.2L4.97 5.6L21.4 5.6L20.16 11.2Z" fill="#737373" fill-opacity="1.000000" fill-rule="nonzero"/>
                      </svg>
                    </a>
                  </li>
                </ul>
              </div>
              <a href="#">
                <svg width="22.857178" height="13.714355" viewBox="0 0 22.8572 13.7144" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <path id="Vector" d="M0 0L22.85 0L22.85 2.28L0 2.28L0 0ZM5.71 5.71L22.85 5.71L22.85 8L5.71 8L5.71 5.71ZM12.85 11.42L22.85 11.42L22.85 13.71L12.85 13.71L12.85 11.42Z" fill="#737373" fill-opacity="1.000000" fill-rule="nonzero"/>
                </svg>
              </a>
            </div>
          </div>
        </div>
        <!-- Mobile Menu -->
        <div class="w-full bg-white top-0 left-0 pt-[165px] lg:hidden pb-[98px]">
          <ul class="flex flex-col text-center space-y-[30px]">
            <li><a href="#" class="text-[30px] leading-[45px] tracking-[0.2px] text-[#737373] hover:text-black">Home</a></li>
            <li><a href="#" class="text-[30px] leading-[45px] tracking-[0.2px] text-[#737373] hover:text-black">Product</a></li>
            <li><a href="#" class="text-[30px] leading-[45px] tracking-[0.2px] text-[#737373] hover:text-black">Pricing</a></li>
            <li><a href="#" class="text-[30px] leading-[45px] tracking-[0.2px] text-[#737373] hover:text-black">Contact</a></li>
          </ul>
        </div>
      </header>