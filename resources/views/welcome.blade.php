<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sant Pasta - Свежая паста ручной работы</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#2F2F2F] bg-[#FBF8F8] ">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white">
        <div class="max-w-[1920px] mx-auto px-[120px] h-[83px] flex items-center justify-between">
            <div class="flex items-center gap-[51px]">
                <img src="{{ asset('images/logo.png') }}" alt="Sant Pasta" class="h-[30px] w-[199px] object-contain">
                <nav class="flex items-center gap-[30px] text-[14px] font-normal">
                    <a href="#" class="text-[#2F2F2F] hover:text-gold transition-colors">Паста короткая</a>
                    <a href="#" class="text-[#2F2F2F] hover:text-gold transition-colors">Паста длинная</a>
                    <a href="#" class="text-[#2F2F2F] hover:text-gold transition-colors">О компании</a>
                    <a href="#" class="text-[#2F2F2F] hover:text-gold transition-colors">Доставка</a>
                    <a href="#" class="text-[#2F2F2F] hover:text-gold transition-colors">Контакты</a>
                </nav>
            </div>
            <div class="flex items-center gap-[30px]">
                <a href="tel:+79052224232" class="flex items-center gap-[10px] text-[14px] font-normal text-[#2F2F2F] hover:text-gold transition-colors">
                    <span>+7 905 222 42 32</span>
                </a>
                <button class="w-[191px] h-[42px] bg-gold text-white text-[14px] font-normal rounded hover:bg-gold-light transition-colors">
                    Заказать звонок
                </button>
            </div>
        </div>
    </header>

    <!-- Banner -->
    <section class="pt-[83px]">
        <div class="max-w-[1920px] mx-auto relative">
                <img src="{{ asset('images/banner_bg.png') }}" alt="Banner" class="w-full h-[696px] object-cover">
            <div class="absolute top-0 left-0 right-0 bottom-0 flex flex-col justify-center items-center text-center">
                <h1 class="text-[80px] font-bold text-white mb-[30px] leading-[81px]">
                    Свежая паста<br>ручной работы
                </h1>
                <p class="text-[18px] text-white/80 max-w-[570px]">
                    Лучшая мука северных регионов Италии, проверенные годами рецепты жителей Пармы, внимание ко всем этапам производства и безудержная любовь к своему делу.
                </p>
            </div>
            <div class="absolute bottom-[60px] left-1/2 -translate-x-1/2 flex gap-[42px]">
                <span class="w-[16px] h-[16px] rounded-full bg-gold"></span>
                <span class="w-[16px] h-[16px] rounded-full bg-white/50"></span>
                <span class="w-[16px] h-[16px] rounded-full bg-white/50"></span>
            </div>
        </div>
    </section>

    <!-- Fresh Pasta Section -->
    <section class="py-[120px] bg-light-bg">
        <div class="max-w-[1920px] mx-auto px-[120px] flex items-center gap-[120px]">
            <div class="flex-1">
                <img src="{{ asset('images/foto_2.png') }}" alt="Свежая паста" class="w-[638px] h-[639px] object-cover">
                <img src="" alt="">
            </div>
            <div class="flex-1">
              
                <h2 class="text-[61px] font-bold mb-[40px]">Свежая паста<br>ручной работы</h2>
                <p class="text-[18px] leading-[30px] mb-[30px] max-w-[505px]">
                    Мы производим настоящую домашнюю пасту (pasta fresca) из лучшего итальянского сырья на лучшем итальянском оборудовании, внимательно соблюдая оригинальные рецептуры и строго контролируя качество выпускаемой продукции.
                </p>
                <p class="text-[18px] leading-[30px] mb-[40px] max-w-[505px]">
                    Мы не используем никаких консервантов или искусственных красителей. Только натуральные свежие продукты, прошедшие строгий контроль качества.
                </p>
                <a href="#" class="inline-flex items-center gap-[10px] text-gold-dark font-medium text-[14px] hover:text-gold transition-colors group">
                    Подробнее
                    <svg class="w-[17px] h-[17px] transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-[120px] bg-[#212121]">
        <div class="max-w-[1920px] mx-auto px-[120px]">
            <div class="flex gap-[60px] items-center">
                <div class="flex flex-col gap-[20px]">
                    <img src="{{ asset('images/mini1.png') }}" alt="Фото 1" class="w-[150px] h-[150px] object-cover border-[3px] border-gold rounded-full">
                    <img src="{{ asset('images/mini2.png') }}" alt="Фото 2" class="w-[150px] h-[150px] object-cover border-[3px] border-[#C4C4C4] rounded-full">
                    <img src="{{ asset('images/mini3.png') }}" alt="Фото 3" class="w-[150px] h-[150px] object-cover border-[3px] border-[#C4C4C4] rounded-full">
                </div>
                <img src="{{ asset('images/big.png') }}" alt="Евгений Мальцев" class="w-[432px] h-[398px] object-cover">
                <div class="flex-1 text-white">
                    <h2 class="text-[61px] font-bold mb-[60px]">Наша команда</h2>
                    <div class="mb-[40px]">
                        <p class="text-[22px] font-bold mb-[10px]">Евгений Мальцев</p>
                        <p class="text-[18px] font-medium text-white/60">Бренд-шеф</p>
                    </div>
                    <p class="text-[16px] leading-[168%] mb-[30px] max-w-[505px]">
                        Безумно любит своё дело. Каждый день он замешивает свежее тесто и заготавливает лучшие начинки для создания той самой итальянской классики.
                    </p>
                    <p class="text-[16px] leading-[168%] max-w-[505px]">
                        Каждый понедельник Евгений представляет экспериментальную пасту недели, вкус которой не станет серийным. Следите за новостями, успейте попробовать.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Photos Gallery -->
    <section class="bg-light-bg">
        <img src="{{ asset('images/foto_block.png') }}" alt="Фото" class="w-full object-cover">
    </section>

    <!-- Products Section -->
    <section class="py-[120px] bg-white">
        <div class="max-w-[1920px] mx-auto px-[120px]">
            <h2 class="text-[61px] font-bold mb-[60px] text-center">Наша продукция</h2>
            
            <!-- Tabs -->
            <div class="flex gap-[30px] mb-[60px]">
                <div class="w-[196px] h-[44px] bg-white border border-black text-black text-[18px] font-medium rounded-[22px] flex items-center justify-center">Паста короткая</div>
                <div class="px-[30px] py-[12px] bg-transparent text-[#2F2F2F] text-black text-[18px] font-medium border border-[#212121]/20 rounded-[2px] hover:border-gold hover:text-gold transition-colors">Паста длинная</div>
                <a href="#" class="ml-auto text-[18px] text-gold-dark font-medium hover:text-gold transition-colors group flex items-center gap-[10px]">
                    Вся продукция
                    <svg class="w-[17px] h-[17px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Filter tabs -->
            <div class="flex gap-[50px] mb-[50px] text-[14px] text-black">
                <button class="text-black font-medium">форма</button>
                <button class="hover:text-gold transition-colors">цвет</button>
                <button class="hover:text-gold transition-colors">характеристики</button>
                <button class="hover:text-gold transition-colors">осн ингридиент</button>
            </div>

            <!-- Product Cards -->
            <div class="flex justify-center gap-[24px]">
   


@foreach($products as $product)
  <div class="w-[280px]">
        <div class="bg-[#FBF8F8] p-[20px] mb-[20px]">
            <img src="{{ asset('images/' . $product->photo) }}" alt="{{ $product->name }}" class="w-[277px] h-[275px] object-cover">
        </div>
        <h3 class="text-[16px] font-bold mb-[10px]">{{ $product->name }}</h3>
        <p class="text-[14px] text-[#777] mb-[15px] leading-[168%]">{{ $product->description }}</p>
        <div class="flex items-center justify-between">
            <span class="text-[18px] font-bold text-gold">{{ $product->price }} ₽</span>
            <button class="w-[107px] h-[46px] bg-gold text-white text-[14px] font-medium rounded hover:bg-gold-light transition-colors">Купить</button>
        </div>
    </div>
@endforeach
                 
           
     

            
        </div>
    </section>

    <!-- About Section -->
    <section class="">
        <div class="max-w-[1920px] mx-auto flex">
            <div class="flex-1 bg-[#FBF8F8] p-[120px]">
                <h2 class="text-[61px] font-bold mb-[40px]">О нас</h2>
                <p class="text-[18px] leading-[30px] mb-[30px] max-w-[514px] w-[100%]">
                    Мы производим настоящую домашнюю пасту (pasta fresca) из лучшего итальянского сырья на лучшем итальянском оборудовании, внимательно соблюдая оригинальные рецептуры и строго контролируя качество выпускаемой продукции.
                </p>
                <p class="text-[18px] leading-[30px] mb-[40px] max-w-[514px] w-[100%]">
                    Мы не используем никаких консервантов или искусственных красителей. Только натуральные свежие продукты, прошедшие строгий контроль качества.
                </p>
                <a href="#" class="inline-flex items-center gap-[10px] text-gold-dark font-medium text-[14px] hover:text-gold transition-colors group">
                    Подробнее
                    <svg class="w-[17px] h-[17px] transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
            <div class="w-[1120px] relative">
                <img src="{{ asset('images/bg.png') }}" alt="О нас" class="w-[1120px] h-[616px] object-cover">
              
            </div>
        </div>
    </section>

    <!-- Delivery Section -->
    <section class=" bg-[#ECDCBD]">
        <div class="max-w-[1920px] mx-auto px-[120px]">
            <div class="flex gap-[120px]">
                <div class="flex-1 flex">
                                       <img src="{{ asset('images/foto_1.png') }}" alt="Карта" class="w-full h-[540px] object-cover">
                 <div class="ml-[71px]">  <h2 class="text-[61px] mb-[60px]">Доставка</h2>
<div class="mb-[50px]">
                        <img src="{{ asset('images/macarons.png') }}" alt="Macarons" class="h-[30px]">
                    </div>
                    <div class="flex flex-col gap-[30px]">
                        <div class="flex items-center">
                            <div class="text-[26px] font-medium text-[#2F2F2F] mr-[39px]">1</div>
                            <div class="text-[16px]"><strong>1500 ₽</strong> Минимальная сумма заказа</div>
                        </div>
                        <div class="border-t border-[#EBC79E] pt-[30px] flex items-center">
                            <div class="text-[26px] font-medium text-[#2F2F2F] mr-[39px]">2</div>
                            <div class="text-[16px]">Заказы, оформленные до <strong>18:00</strong>, доставляем на следующий день.</div>
                        </div>
                        <div class="border-t border-[#EBC79E] pt-[30px] flex items-center">
                            <div class="text-[26px] font-medium text-[#2F2F2F] mr-[39px]">3</div>
                            <div class="text-[16px]">Заказы, оформленные после <strong>18:00</strong> доставляем через день.</div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="flex-1 relative">
                  
                 
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Questions & Footer -->
    <section class="py-[120px] relative">
        <div class="max-w-[1920px] mx-auto flex justify-end">
            <div class="w-[1920px] absolute left-0 top-0 h-[972px]">
                <img src="{{ asset('images/footer_bg.png') }}" alt="Footer bg" class="w-[100%] h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent"></div>
            </div>
            <div class="relative z-10 w-[550px] mr-[120px]">
                <h2 class="text-[36px] font-bold text-white mb-[55px]">Остались вопросы?</h2>
                <p class="text-[18px] text-white/80 mb-[40px]">Заполните небольшую форму и наш менеджер свяжется с вами в ближайшее время</p>
                <form class="space-y-[20px]">
                    <div>
                        <input type="text" placeholder="Имя" class="w-[333px] h-[38px] bg-transparent border-b border-white/30 text-white placeholder-white/50 focus:border-gold focus:outline-none">
                    </div>
                    <div>
                        <input type="tel" placeholder="Телефон" class="w-[333px] h-[53px] bg-transparent border-b border-white/30 text-white placeholder-white/50 focus:border-gold focus:outline-none">
                    </div>
                    <div>
                        <input type="email" placeholder="E-mail" class="w-[333px] h-[38px] bg-transparent border-b border-white/30 text-white placeholder-white/50 focus:border-gold focus:outline-none">
                    </div>
                    <button type="submit" class="w-[135px] h-[46px] bg-gold text-white text-[14px] font-medium rounded hover:bg-gold-dark transition-colors">
                        Отправить
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#2D2D2D] ">
        <div class="max-w-[1920px] mx-auto px-[120px]">
            <div class="flex justify-between items-start">
                <div>
                    <img src="{{ asset('images/logo_footer.png') }}" alt="Sant Pasta" class="h-[30px] w-[196px] object-contain mb-[50px]">
                    <div class="flex gap-[30px] text-[14px] text-white/60">
                        <a href="#" class="hover:text-gold transition-colors">Паста короткая</a>
                        <a href="#" class="hover:text-gold transition-colors">Паста длинная</a>
                        <a href="#" class="hover:text-gold transition-colors">О компании</a>
                        <a href="#" class="hover:text-gold transition-colors">Доставка</a>
                        <a href="#" class="hover:text-gold transition-colors">Контакты</a>
                    </div>
                </div>
                <div class="flex gap-[60px]">
                    <div>
                        <p class="text-[14px] text-white/60 mb-[15px]">Поиск</p>
                        <input type="search" placeholder="Поиск" class="w-[280px] h-[43px] bg-[#3D3D3D] border-none rounded px-[15px] text-white placeholder-white/40 focus:outline-none focus:ring-1 focus:ring-gold">
                    </div>
                    <div>
                        <p class="text-[14px] text-white/60 mb-[10px]">+7 905 222 42 32</p>
                        <button class="w-[135px] h-[46px] bg-white text-[#2F2F2F] text-[14px] font-normal rounded hover:bg-gold hover:text-white transition-colors">
                            Обратный звонок
                        </button>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/10 mt-[50px] pt-[30px] flex justify-between items-center">
                <p class="text-[13px] text-white/40">© 2020 Universe, Все права защищены</p>
                <div class="flex gap-[20px]">
                    <a href="#" class="w-[37px] h-[37px] bg-[#3D3D3D] rounded-full flex items-center justify-center hover:bg-gold transition-colors">
                        <span class="text-white text-[14px]">VK</span>
                    </a>
                    <a href="#" class="w-[37px] h-[37px] bg-[#3D3D3D] rounded-full flex items-center justify-center hover:bg-gold transition-colors">
                        <span class="text-white text-[14px]">FB</span>
                    </a>
                    <a href="#" class="w-[37px] h-[37px] bg-[#3D3D3D] rounded-full flex items-center justify-center hover:bg-gold transition-colors">
                        <span class="text-white text-[14px]">IN</span>
                    </a>
                    <a href="#" class="w-[37px] h-[37px] bg-[#3D3D3D] rounded-full flex items-center justify-center hover:bg-gold transition-colors">
                        <span class="text-white text-[14px]">TG</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
