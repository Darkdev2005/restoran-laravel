<x-layouts.main>
    <x-page-header>
        Service
    </x-page-header>


     <!-- Service Start -->
     <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-user-tie text-primary mb-4"></i>
                            <h5>Master Chefs</h5>
                            <p>Diam elitr kasd sed at elitr sed ipsum justo dolor sed clita amet diam</p>
                        </div>
                        <div class="text-center mt-3">
                            <a class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#chefModal">Read More</a>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-utensils text-primary mb-4"></i>
                            <h5>Quality Food</h5>
                            <p>Diam elitr kasd sed at elitr sed ipsum justo dolor sed clita amet diam</p>
                        </div>
                        <div class="text-center mt-3">
                            <a class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#qualityFoodModal">Read More</a>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-cart-plus text-primary mb-4"></i>
                            <h5>Online Order</h5>
                            <p>Bizning onlayn buyurtma xizmati orqali osongina sevimli taomlaringizga buyurtma bering.</p>
                        </div>
                        <div class="text-center mt-3">
                            <a class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#onlineOrderModal">Read More</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4 d-flex flex-column align-items-center text-center">
                            <i class="fa fa-3x fa-headset text-primary mb-4"></i>
                            <h5>24/7 Service</h5>
                            <p>Bizning xizmatimiz sizga istalgan vaqtda yordam berishga tayyor va ishonchli!</p>
                        </div>
                        <div class="text-center mt-3">
                            <a class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#service24Modal">Read More</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Service End -->

</x-layouts.main>
<!-- Master Chefs Modal -->
<div class="modal fade" id="chefModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Master Chefs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bizning professional oshpazlarimiz yuqori sifatli ingredientlar bilan ajoyib taomlar tayyorlaydi.</p>
            </div>
        </div>
    </div>
</div>

<!-- Quality Food Modal -->
<div class="modal fade" id="qualityFoodModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quality Food</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Biz eng yuqori sifatli ingredientlardan foydalangan holda mazali va foydali taomlar tayyorlaymiz.</p>
            </div>
        </div>
    </div>
</div>
<!-- Online Order Modal -->
<div class="modal fade" id="onlineOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Online Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>
                    Bizning onlayn buyurtma xizmati orqali tez va oson usulda sevimli taomlaringizni buyurtma qilishingiz mumkin.
                    Zamonaviy texnologiyalar yordamida, biz sizga qulay va ishonchli xizmatni taklif qilamiz.
                    Endi uydan chiqmasdan ham mazali taomlarga buyurtma berish imkoniyatiga egasiz!
                </p>
            </div>
        </div>
    </div>
</div>
<!-- 24/7 Service Modal -->
<div class="modal fade" id="service24Modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">24/7 Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>
                    Biz mijozlarimizga doimiy qo‘llab-quvvatlash va yordam ko‘rsatishga tayyormiz.
                    Kun-u tun ishlaydigan xizmatimiz orqali har qanday savolingiz yoki muammoingiz bo‘yicha murojaat qilishingiz mumkin.
                    Xizmatimiz har doim tezkor, sifatli va mijozlar ehtiyojlarini qondirishga yo‘naltirilgan.
                </p>
            </div>
        </div>
    </div>
</div>


</body>
</html>

