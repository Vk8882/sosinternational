<style>


button:focus,
input:focus {
  outline: none;
  box-shadow: none;
}
a,
a:hover {
  text-decoration: none;
}



/*----------multiple-file-upload-----------*/
.file-upload-contain {
  position: relative;
  /* margin-bottom: 40px; */
}
.file-upload-contain .file-input,
.file-upload-contain .file-preview {
  position: initial;
}
.file-upload-contain .file-drop-zone {
  border: 1px solid #ffffff61;
  transition: 0.3s;
  margin: 0;
  padding: 0;
  /* border-radius: 20px; */
  background-color: #000;
  min-height: auto;
}
.file-upload-contain .file-drop-zone.clickable:hover,
.file-upload-contain .file-drop-zone.clickable:focus,
.file-upload-contain .file-highlighted {
  /* border: 2px dashed #1e80e8 !important; */
  /* background-color: #dfedfc; */
}
.upload-area{
    text-align:center;
}
.upload-area i {
  color: #fff;
  font-size: 50px;
}
.upload-area p {
  margin-bottom: 10px;
  margin-top: 10px;
  font-size: 13px;
  font-weight: 600;
  /* color: #2580e8; */
}
.upload-area p b {
  color: #1e80e8;
}
.upload-area button {
  padding: 8px 16px;
  min-width: 150px;
  font-size: 16px;
  font-weight: 600;
  color: #000;
  background-color: #fff;
  border: 2px solid #fff;
  border-radius: 50px;
  transition: 0.3s;
}
.upload-area button:hover {
  background-color: #1e80e8;
  box-shadow: 0px 4px 8px rgb(37 128 232 / 48%);
}
.file-preview {
  padding: 0;
  border: none;
  margin-bottom: 10px;
}
.file-preview .fileinput-remove {
  display: none;
}
.file-drop-zone-title {
  padding: 16px 10px;
  
}
.file-drop-zone .file-preview-thumbnails {
  cursor: pointer;
}
.file-preview-frame {
  cursor: default;
  display: flex;
  align-items: center;
  border: none;
  background-color: #2580e8;
  box-shadow: none;
  border-radius: 8px;
  width: 100%;
  padding: 15px;
  margin: 8px 0px;
}
.file-preview-frame:not(.file-preview-error):hover {
  border: none;
  box-shadow: 0 0 10px 0 rgb(0 0 0 / 20%);
}
.file-preview-frame .kv-file-content {
  min-width: 45px;
  min-height: 45px;
  width: 45px;
  height: 45px;
  border-radius: 4px;
  margin-right: 10px;
  background-color: #fff;
  padding: 3px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.file-preview-image {
  border-radius: 4px;
}
.file-preview-frame .file-footer-caption {
  padding-top: 0;
}
.file-preview-frame .file-footer-caption {
  text-align: left;
  margin-bottom: 0;
}
.file-detail {
  font-size: 14px;
  height: auto;
  width: 100%;
  line-height: initial;
}
.file-detail .file-caption-name {
  color: #fff;
  font-size: 15px;
  font-weight: 600;
  margin-bottom: 6px;
}
.file-detail .file-size {
  color: #f1f8fe;
  font-size: 12px;
}
.kv-zoom-cache {
  display: none;
}
.file-preview-frame .file-thumbnail-footer {
  height: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
}
.file-preview-frame .file-drag-handle,
.file-preview-frame .file-upload-indicator {
  float: none;
}
.file-preview-frame .file-footer-buttons {
  float: none;
  display: flex;
  align-items: center;
}
.file-preview-status.text-center {
  display: none;
}
.kv-file-remove.file-remove {
  border: none;
  background-color: #ef2f2f;
  color: #fff;
  width: 25px;
  height: 25px;
  font-size: 12px;
  border-radius: 4px;
  margin: 0px 4px;
}
.file-drag-handle.file-drag {
  border: none;
  background-color: #fff;
  color: #2580e8;
  width: 25px;
  height: 25px;
  font-size: 12px;
  border-radius: 4px;
  margin: 0px 4px;
}
.kv-file-upload.file-upload {
  border: none;
  background-color: #48bd22;
  color: #fff;
  width: 25px;
  height: 25px;
  font-size: 12px;
  border-radius: 4px;
  margin: 0px 4px;
}
.file-thumb-loading {
  background: none !important;
}
.file-preview-frame.sortable-chosen {
  background-color: #64a5ef;
  border-color: #64a5ef;
  box-shadow: none !important;
}
.progress{
    display:none;
}
#multiplefileupload{
    display:none;
}
.btn-default{
display:none;
}

</style>
<?php include("include/head.php");?>
<?php include("include/header.php");?>

    <main class="main-root">

        <div id="dsn-scrollbar">
            <div class="dsn-slider-global has-horizontal dsn-slider v-dark dsn-header-animation">
                <div class="dsn-root-slider content-slider">
                    <div class="bg-container  p-relative h-100">
                        <div class="slide-inner h-100 ">
                            <div class="swiper-wrapper">
                                <div class="slide-item swiper-slide over-hidden">
                                    <div class="image-bg cover-bg w-100 h-100 " data-overlay="5"
                                        data-swiper-parallax="50%" data-swiper-parallax-scale="1.1">
                                        <!-- <img class="cover-bg-img"
                                            src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                            data-dsn-src="assets/img/project/project1/1.jpg" alt=""> -->
                                            <!-- <video src="assets/img/mountain/banner_video.mp4"></video> -->
                                            <video controls="false" loop="true" autoplay="autoplay" class="video-custom">
                                                <source src="assets/img/mountain/banner_video.mp4" type="video/mp4">
                                                <source src="movie.ogg" type="video/ogg">
                                                Your browser does not support the video tag.
                                                </video>

                                    </div>

                                    <div class="slide-content p-absolute ">
                                        <div class="content p-relative">
                                            <div class="metas d-inline-block mb-20">
                                                <!-- <span>house</span><span>Architecture</span> -->
                                            </div>
                                            <div class="d-block"></div>
                                           
                                            <h1 class="title line-title user-no-selection d-inline-block ">
                                                <a href="ongoing-project.php" class="effect-ajax" data-dsn-ajax="slider">We Make Your Dream <br> a Reality.
                                                    
                                                    </a>
                                            </h1>

                                        </div>

                                    </div>
                                </div>

                                <div class="slide-item swiper-slide over-hidden">
                                    <div class="image-bg cover-bg w-100 h-100 " data-overlay="6"
                                        data-swiper-parallax="50%" data-swiper-parallax-scale="1.1">
                                        <img class="cover-bg-img"
                                            src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                            data-dsn-src="assets/img/project/project2/1.jpg" alt="">
                                    </div>
                                    <div class="slide-content p-absolute ">
                                        <div class="content p-relative">
                                            <div class="metas d-inline-block mb-20">
                                                <span>Architecture</span><span>Home</span>
                                            </div>
                                            <div class="d-block"></div>
                                            <h1 class="title line-title user-no-selection d-inline-block ">
                                                <a href="project-2.html" class="effect-ajax"
                                                    data-dsn-ajax="slider">Bloom Office interior</a>
                                            </h1>

                                        </div>

                                    </div>
                                </div>

                                <!-- <div class="slide-item swiper-slide over-hidden">
                                    <div class="image-bg cover-bg w-100 h-100 " data-overlay="5"
                                        data-swiper-parallax="50%" data-swiper-parallax-scale="1.1">
                                        <img class="cover-bg-img"
                                            src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                            data-dsn-src="assets/img/project/project3/1.jpg" alt="">
                                    </div>
                                    <div class="slide-content p-absolute ">
                                        <div class="content p-relative">
                                            <div class="metas d-inline-block mb-20">
                                                <span>Architecture</span><span>kitchen</span>
                                            </div>
                                            <div class="d-block"></div>
                                            <h1 class="title line-title user-no-selection d-inline-block ">
                                                <a href="project-3.html" class="effect-ajax"
                                                    data-dsn-ajax="slider">Central Park</a>
                                            </h1>

                                        </div>

                                    </div>
                                </div> -->

                                <!-- <div class="slide-item swiper-slide over-hidden">
                                    <div class="image-bg cover-bg w-100 h-100 " data-overlay="5"
                                        data-swiper-parallax="50%" data-swiper-parallax-scale="1.1">
                                        <img class="cover-bg-img"
                                            src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                            data-dsn-src="assets/img/project/project4/1.jpg" alt="">
                                    </div>
                                    <div class="slide-content p-absolute ">
                                        <div class="content p-relative">
                                            <div class="metas d-inline-block mb-20">
                                                <span>living</span><span>Architecture</span>
                                            </div>
                                            <div class="d-block"></div>
                                            <h1 class="title line-title user-no-selection d-inline-block ">
                                                <a href="project-4.html" class="effect-ajax"
                                                    data-dsn-ajax="slider">Small modern house</a>
                                            </h1>

                                        </div>

                                    </div>
                                </div> -->

                                <!-- <div class="slide-item swiper-slide over-hidden">
                                    <div class="image-bg cover-bg w-100 h-100 " data-overlay="5"
                                        data-swiper-parallax="50%" data-swiper-parallax-scale="1.1">
                                        <img class="cover-bg-img"
                                            src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                            data-dsn-src="assets/img/project/project5/1.jpg" alt="">
                                    </div>
                                    <div class="slide-content p-absolute ">
                                        <div class="content p-relative">
                                            <div class="metas d-inline-block mb-20">
                                                <span>living</span><span>Architecture</span>
                                            </div>
                                            <div class="d-block"></div>
                                            <h1 class="title line-title user-no-selection d-inline-block ">
                                                <a href="project-5.html" class="effect-ajax"
                                                    data-dsn-ajax="slider">Living room design</a>
                                            </h1>

                                        </div>

                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                   <div
                        class="dsn-slider-content p-absolute h-100 w-100 z-index-2 top-0 left-0 dsn-hero-parallax-title">
                        <div class="dsn-container d-flex justify-content-end pb-100 w-100 h-100 flex-column"></div>
                    </div>

                    <!--  <div class="next-slide-box">
                        <div class="swiper-wrapper" role="navigation">
                            <div class="slide-item swiper-slide over-hidden">
                                <div class="box-next-content">
                                    <div class="box-img">
                                        <img src="assets/img/project/project2/1.jpg" alt="">
                                    </div>
                                    <div class="box-title background-main">
                                        <span class="num">02</span>
                                        <h3>Bloom Office interior </h3>
                                    </div>
                                </div>
                            </div>

                            <div class="slide-item swiper-slide over-hidden">
                                <div class="box-next-content ">
                                    <div class="box-img">
                                        <img src="assets/img/project/project3/1.jpg" alt="">
                                    </div>
                                    <div class="box-title background-main">
                                        <span class="num">03</span>
                                        <h3>Central Park</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="slide-item swiper-slide over-hidden">
                                <div class="box-next-content ">
                                    <div class="box-img">
                                        <img src="assets/img/project/project4/1.jpg" alt="">
                                    </div>
                                    <div class="box-title background-main">
                                        <span class="num">04</span>
                                        <h3>Small modern house</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="slide-item swiper-slide over-hidden">
                                <div class="box-next-content ">
                                    <div class="box-img">
                                        <img src="assets/img/project/project5/1.jpg" alt="">
                                    </div>
                                    <div class="box-title background-main">
                                        <span class="num">05</span>
                                        <h3>Living room design</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="slide-item swiper-slide over-hidden">
                                <div class="box-next-content ">
                                    <div class="box-img">
                                        <img src="assets/img/project/project1/1.jpg" alt="">
                                    </div>
                                    <div class="box-title background-main">
                                        <span class="num">01</span>
                                        <h3>Small modern house</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="progress-nav dsn-container">
                        <div class="progress-number">
                            <span class="slider-current-index">01</span>
                        </div>
                        <div class="progress-w">
                            <div class="progress-w-affter"></div>
                        </div>
                    </div>

                    <div class="control-nav">
                        <div class="prev-container slider-button-prev">
                            <svg class="border-svg" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 104 104">
                                <defs>
                                    <circle id="a" cx="52" cy="52" r="52" />
                                    <mask id="b" x="0" y="0">
                                        <path d="M0 0h104v104H0z" />
                                        <use xlink:href="#a" />
                                    </mask>
                                </defs>
                                <use fill-opacity="0" stroke-dasharray="4 6 4 6" stroke-width="2" mask="url(#b)"
                                    xlink:href="#a" />
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28.214 23.057">
                                <g fill="none" stroke-linecap="square" stroke-width="1.5">
                                    <path d="M23.528 11.685h-20M16.685 19.528l8-8-8-8" />
                                </g>
                            </svg>
                        </div>

                        <div class="next-container slider-button-next">
                            <svg class="border-svg" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 104 104">
                                <defs>
                                    <circle id="d" cx="52" cy="52" r="52" />
                                    <mask x="0" y="0">
                                        <path d="M0 0h104v104H0z" />
                                        <use xlink:href="#a" />
                                    </mask>
                                </defs>
                                <use fill-opacity="0" stroke-dasharray="4 6 4 6" stroke-width="2" mask="url(#b)"
                                    xlink:href="#d" />
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28.214 23.057">
                                <g fill="none" stroke-linecap="square" stroke-width="1.5">
                                    <path d="M23.528 11.685h-20M16.685 19.528l8-8-8-8" />
                                </g>
                            </svg>
                        </div>
                    </div> -->
                </div>
            </div>
          <br><br>
            <div class="wrapper">
            
            <section class="about-block section-padding over-hidden  bg-custom pt-0 mb-5">
                    <div class="container">
                        <div class="d-grid grid-lg-2 " style="align-items:center;" >
                            <div class="box-text">
                                <div class="mb-30 p-relative">
                                    <!-- <h5 class="sub-heading mb-15 pb-15 text-custom1">About STUDIO</h5> -->
                                    <h2 class="section-title text-uppercase text-custom1">Welcome  <strong>to SOS </strong>
                                    </h2>
                                </div>

                                <p class="max-w570 dsn-up mb-10 text-custom1 text-justify1">
                                Welcome to SOS Infrabulls International Pvt. Ltd.! Established in 2019, our company is dedicated to helping you find your dream property. Our primary focus is on Residential, Commercial, and Industrial land, offering both investment and resale deals to suit your needs.
                                </p>

                                <p class="max-w570 dsn-up text-custom1 text-justify1">
                                We invite you to explore our website and discover the wide range of properties we have to offer. With our expertise and guidance, we are confident you will find the perfect property to suit your needs. Thank you for choosing SOS Infrabulls International Pvt. Ltd. as your trusted partner in real estate.

                                </p>

                                <!-- <div class="process-block background-main mt-30 text-custom1">
                                    <span>Idea &amp; Start</span>
                                    <span>Design &amp; Crate</span>
                                    <span>Build &amp; finish</span>
                                </div> -->

                                <!-- <div class="d-grid grid-sm-2 d-grid-no-space mt-30 ">
                                    <ul class="lest-icon text-custom1">
                                        <li>Security</li>
                                        <li>Opportunity</li>
                                        <li>Sincerity</li>
                                    </ul>

                                    <ul class="lest-icon text-custom1">
                                        <li>Experience</li>
                                        <li>Affordable Pricing</li>
                                        <li>Customer Satisfaction</li>
                                    </ul>
                                </div> -->
                            </div>

                            <div >
                                <!-- <div class="box-img"> -->
                                    <!-- <div class="inner"> -->
                                        <img src="assets/img/mountain/1200.png" alt="" style="margin-top: 45px">
                                    <!-- </div> -->
                                <!-- </div> -->

                                <!-- <div class="box-img d-flex flex-column justify-content-end">
                                    <div class="inner">
                                        <img src="assets/img/about-2.jpg" alt="">
                                    </div>
                                </div> -->
                            </div>
                        </div>


                    </div>
                </section>


                
<section>
<div class="our-services section-padding background-section bg-white">
                    <div class="container mb-70 p-relative">
                        <!-- <h5 class="sub-heading mb-15 pb-15">OUR SERVICES</h5> -->
                        <h2 class="section-title text-uppercase">Why Choose<strong> SOS ?</strong>
                        </h2>
                    </div>
                    <div class="container">
                        <div class="d-grid grid-lg-3 grid-md-2 d-grid-no-space">
                            <div class="services-item">
                                <div class="services-inner p-relative border">
                                    <div class="icon mb-30">
                                        <img src="assets/img/services/service-01.png" alt="">
                                    </div>
                                    <h4 class="title-block p-relative mb-20">
                                        <!-- <span class="number  stroke">01</span> -->
                                        <span class="text">SECURITY</span>
                                    </h4>
                                    <p class="text-justify1">At SOS we understand that buying a property is a significant investment. That's why we prioritize the security of the investment made by our clients in SOS properties. We take every measure to ensure that your investment is safe and secure, from conducting thorough property inspections to providing transparent and accurate financial reporting.</p>

                                   
                                </div>
                            </div>

                            <div class="services-item">
                                <div class="services-inner p-relative border">
                                    <div class="icon mb-30">
                                        <img src="assets/img/mountain/O.png" alt="">
                                    </div>
                                    <h4 class="title-block p-relative mb-20">
                                        <!-- <span class="number  stroke">02</span> -->
                                        <span class="text">OPPORTUNITY</span>
                                    </h4>
                                    <p class="text-justify1">We believe in providing our clients with the opportunity for growth and success. We're passionate about helping people who have invested in our properties achieve their financial goals and maximize their profits. Whether you're looking for long-term rental income or short-term returns on your investment, we'll work with you to create a strategy that meets your needs.</p>

                                </div>
                            </div>

                            <div class="services-item">
                                <div class="services-inner p-relative border">
                                    <div class="icon mb-30">
                                        <img src="assets/img/services/service-01.png" alt="">
                                    </div>
                                    <h4 class="title-block p-relative mb-20">
                                        <!-- <span class="number  stroke">03</span> -->
                                        <span class="text">SINCERITY</span>
                                    </h4>
                                    <p class="text-justify1">We understand the importance of trust and transparency in the real estate industry. We works closely with you to ensure that your investment aligns with your financial goals and that you have a clear understanding of the risks and rewards involved. With SOS Real Estate, you can trust that we'll always act in your best interests and with the utmost sincerity.</p>

                                  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</section>
  <!-- <section>

            
           <div class="brand skills-circular p-relative" data-dsn-title="Skills" data-dsn-animate="section">

<div class="circular-wrap p-relative section-padding v-dark-head">
    <div class="bg-section p-absolute w-100 h-100 over-hidden top-0">
        <div class="before-z-index h-100" data-dsn-grid="move-up" data-overlay="7">
            <img class="p-absolute cover-bg-img has-top-bottom"
                src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                data-dsn-src="assets/img/project/project2/5-sm.jpg"
                data-dsn-srcset="assets/img/header.jpg 1800w, assets/img/project/project2/5-sm.jpg 768w"
                alt="" data-dsn-speed="30%">
        </div>
    </div>
    <div class="container">
        <div class="d-grid grid-lg-4 grid-sm-2">
            <div class="circular-item p-relative text-center">
                <div class="circle p-relative" data-value="10">
                    <h4 class="v-middle">+</h4>
                </div>
                <h5 class="mt-30 title-block mb-15 text-uppercase">Business Partners </h5>
         
            </div>

            <div class="circular-item p-relative text-center">
                <div class="circle p-relative" data-value="1">
                    <h4 class="v-middle">0</h4>
                </div>
                <h5 class="mt-30 title-block mb-15 text-uppercase">Offices all over the india </h5>
                

            </div>

            <div class="circular-item p-relative text-center">
                <div class="circle p-relative" data-value="0.04">
                    <h4 class="v-middle">0</h4>
                </div>
                <h5 class="mt-30 title-block mb-15 text-uppercase">Satisfied Investors</h5>
               

            </div>

            <div class="circular-item p-relative text-center">
                <div class="circle p-relative" data-value="1">
                    <h4 class="v-middle">0</h4>
                </div>
                <h5 class="mt-30 title-block mb-15 text-uppercase">Core Company Profile</h5>
            

            </div>
        </div>
    </div>

</div>


</div>
           </section> -->
             
<section>
<div class="wrapper">

        

<div class="our-blog p-relative section-padding background-section bg-custom">
        <div class="container mb-70 p-relative">
            <!-- <h5 class="sub-heading mb-15 pb-15">our PROJECT</h5> -->
            <h2 class="section-title text-uppercase text-custom1">Running <strong>Projects
            </strong>
            </h2>
        </div>
        <div class="container">
            <div class="d-grid grid-md-3 grid-sm-2">
                <div class="blog-item blog-meta-custom">
                   <a href="rudraaksh-aangan.php"> </a><div class=""><a href="rudraaksh-aangan.php">
                        <div class="box-img p-relative">
                            <img class="" src="assets/img/mountain/aangan.jpg" alt="">
                        </div>

                        </a><div class="content"><a href="rudraaksh-aangan.php">
                            </a>
                            <div class="blog-meta p-relative mb-15 mt-20 text-uppercase"><a href="rudraaksh-homes.php">
                                            <!-- <span class="d-inline-block">
                                                </span></a><a href="#">March 1, 2020</a>
                                            

                                            <span class="d-inline-block">
                                                <a href="#">Achitecture</a>
                                            </span> -->
                                        </div>
                            <h4 class="title-block title-block-custom"><a href="rudraaksh-aangan.php" class="effect-ajax text-uppercase">RUDRAAKSH Aaagan</a></h4>
                                        <p class="mt-15">Located at sanwar Tehsil</p>

                                        <a href="rudraaksh-aangan.php" class="effect-ajax read-more p-relative mt-15 text-uppercase pl-5 pr-5">Read
                                            More</a>
                           
                        </div>
                    </div>
                    
                </div>

                <div class="blog-item">
                   <a href="rudraaksh-green.php"> </a><div class=""><a href="rudraaksh-green.php">
                        <div class="box-img p-relative">
                            <img class="" src="assets/img/mountain/green.jpg" alt="">
                        </div>

                        </a><div class="content"><a href="rudraaksh-green.php">
                            </a>
                            <div class="blog-meta blog-meta-custom p-relative mb-15 mt-20 text-uppercase"><a href="rudraaksh-homes.php">
                                            <!-- <span class="d-inline-block">
                                                </span></a><a href="#">March 1, 2020</a>
                                             -->

                                            <!-- <span class="d-inline-block">
                                                <a href="#">Achitecture</a>
                                            </span> -->
                                        </div>
                            <h4 class="title-block title-block-custom"><a href="rudraaksh-green.php" class="effect-ajax text-uppercase">RUDRAAKSH Green</a></h4>
                            <p class="mt-15">Locate at Indore Ujjain Highway </p>

                                        <a href="rudraaksh-green.php" class="effect-ajax read-more p-relative mt-15 text-uppercase pl-5 pr-5">Read
                                            More</a>
                            
                        </div>
                    </div>
                    
                </div>

                <div class="blog-item ">
                   <a href="rudraaksh-home.php"> </a><div class=""><a href="rudraaksh-pride.php">
                        <div class="box-img p-relative">
                            <img class="" src="assets/img/mountain/home.jpg" alt="">
                        </div>

                        </a><div class="content"><a href="rudraaksh-home.php">
                            </a>
                            <div class="blog-meta blog-meta-custom p-relative mb-15 mt-20 text-uppercase"><a href="rudraaksh-homes.php">
                                            <!-- <span class="d-inline-block">
                                                </span></a><a href="#">March 1, 2020</a>
                                            

                                            <span class="d-inline-block">
                                                <a href="#"></a>
                                            </span> -->
                                        </div>  
                            <h4 class="title-block title-block-custom"><a href="rudraaksh-home.php" class="effect-ajax text-uppercase">RUDRAAKSH Home</a></h4>
                            <p class="mt-15">Located at lndore-Ujjain 4 Lane to Palia Road</p>

                                        <a href="rudraaksh-home.php" class="effect-ajax read-more p-relative mt-15 text-uppercase pl-5 pr-5">Read
                                            More</a>
                           
                        </div>
                    </div>
                    
                </div>
            
            </div>
            <!-- <br>
            <br>
            <br> -->
           
           
           <center>  <a href="ongoing-project.php" class="effect-ajax text-link mt-50 d-flex text-center">
                                        <span class="text text-uppercase d-flex align-item-center">View More</span>
                                        <span class="icon d-flex align-item-center justify-content-center">
                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512.002 512.002" style="enable-background:new 0 0 512.002 512.002;" xml:space="preserve">
                                                <g>
                                                    <g>
                                                        <path d="M388.425,241.951L151.609,5.79c-7.759-7.733-20.321-7.72-28.067,0.04c-7.74,7.759-7.72,20.328,0.04,28.067l222.72,222.105
			L123.574,478.106c-7.759,7.74-7.779,20.301-0.04,28.061c3.883,3.89,8.97,5.835,14.057,5.835c5.074,0,10.141-1.932,14.017-5.795
			l236.817-236.155c3.737-3.718,5.834-8.778,5.834-14.05S392.156,245.676,388.425,241.951z"></path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                    </a>
</center>
        </div>

    </div>

 

</div>


</section>



<section class="bg-white">
<div class="wrapper bg-white">

        

<div class="our-blog p-relative section-padding background-section bg-white">
        <div class="container mb-70 p-relative">
            <!-- <h2 class="sub-heading mb-15 pb-15">Compeleted PROJECTS</h2> -->
            <h2 class="section-title text-uppercase ">Compeleted  <strong> 
                    Projects</strong>
            </h2>
        </div>
        <div class="container">
            <div class="d-grid grid-md-3 grid-sm-2">
                <div class="blog-item">
                   <a href="alankar-corridor.php"> </a><div class=""><a href="alankar-corridor.php">
                        <div class="box-img p-relative">
                            <img class="" src="assets/img/mountain/alankar.jpg" alt="">
                        </div>

                        </a><div class="content"><a href="alankar-corridor.php">
                            </a><div class="blog-meta p-relative mb-15 mt-20 text-uppercase"><a href="rudraaksh-homes.php">
                                            <!-- <span class="d-inline-block">
                                                </span></a><a href="#">March 1, 2020</a>
                                            

                                            <span class="d-inline-block">
                                                <a href="#">Achitecture</a>
                                            </span> -->
                                        </div>
                            <h4 class="title-block"><a href="alankar-corridor.php" class="effect-ajax text-uppercase">Alankar Corridor</a></h4>
                            <p class="mt-15">Locate at Khandwa Road</p>

                                        <a href="alankar-corridor.php" class="effect-ajax read-more p-relative mt-15 text-uppercase pl-5 pr-5">Read
                                            More</a>
                           
                        </div>
                    </div>
                    
                </div>

                <div class="blog-item">
                   <a href="shri-aanandam.php"> </a><div class=""><a href="shri-aanandam.php">
                        <div class="box-img p-relative">
                            <img class="" src="assets/img/mountain/shree-anandam.jpg" alt="">
                        </div>

                        </a><div class="content"><a href="shri-aanandam.php">
                            </a><div class="blog-meta p-relative mb-15 mt-20 text-uppercase"><a href="rudraaksh-homes.php">
                                            <!-- <span class="d-inline-block">
                                                </span></a><a href="#">March 1, 2020</a>
                                            

                                            <span class="d-inline-block">
                                                <a href="#">Achitecture</a>
                                            </span> -->
                                        </div>
                            <h4 class="title-block"><a href="shri-aanandam.php" class="effect-ajax text-uppercase">Shree Anandam</a></h4>
                            <p class="mt-15">Located at Gram Badodiya Khan lndore Ujjain Highway Road</p>

                                        <a href="shri-aanandam.php" class="effect-ajax read-more p-relative mt-15 text-uppercase pl-5 pr-5">Read
                                            More</a>
                            
                        </div>
                    </div>
                    
                </div>

                <div class="blog-item">
                   <a href="mrigank-residency.php"> </a><div class=""><a href="mrigank-residency.php">
                        <div class="box-img p-relative">
                            <img class="" src="assets/img/mountain/mregank.jpg" alt="">
                        </div>

                        </a><div class="content"><a href="mrigank-residency.php">
                            </a><div class="blog-meta p-relative mb-15 mt-20 text-uppercase"><a href="rudraaksh-homes.php">
                                            <!-- <span class="d-inline-block">
                                                </span></a><a href="#">March 1, 2020</a>
                                            

                                            <span class="d-inline-block">
                                                <a href="#">Achitecture</a>
                                            </span> -->
                                        </div>  
                            <h4 class="title-block"><a href="mrigank-residency.php" class="effect-ajax text-uppercase">Mrigank Residency</a></h4>
                            <p class="mt-15">Locate at Opposite Aurobindo Hospital</p>

                                        <a href="mrigank-residency.php" class="effect-ajax read-more p-relative mt-15 text-uppercase pl-5 pr-5">Read
                                            More</a>
                           
                        </div>
                    </div>
                    
                </div>
            
            </div>
            <!-- <br>
            <br>
            <br> -->
            
           <center>  <a href="complate-project.php" class="effect-ajax text-link mt-50 d-flex align-item-center">
                                        <span class="text text-uppercase d-flex align-item-center">View More</span>
                                        <span class="icon d-flex align-item-center justify-content-center">
                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512.002 512.002" style="enable-background:new 0 0 512.002 512.002;" xml:space="preserve">
                                                <g>
                                                    <g>
                                                        <path d="M388.425,241.951L151.609,5.79c-7.759-7.733-20.321-7.72-28.067,0.04c-7.74,7.759-7.72,20.328,0.04,28.067l222.72,222.105
			L123.574,478.106c-7.759,7.74-7.779,20.301-0.04,28.061c3.883,3.89,8.97,5.835,14.057,5.835c5.074,0,10.141-1.932,14.017-5.795
			l236.817-236.155c3.737-3.718,5.834-8.778,5.834-14.05S392.156,245.676,388.425,241.951z"></path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                    </a>
</center>
        </div>

    </div>

 

</div>


</section>



<section class="bg-custom">
<br>
<br>
<br>
<div class="container mb-70 p-relative">
<!-- <h5 class="sub-heading mb-15 pb-15">Our Events</h5> -->
<h2 class="section-title text-uppercase text-custom1 ">OUR successful   <strong> 
EVENTS</strong>
</h2>
</div>
<section class="slider">
<button class="slider__control prev"><i class="fa fa-chevron-left" aria-hidden="true"></i>
</button>
<button class="slider__control next"><i class="fa fa-chevron-right" aria-hidden="true"></i>
</button>

<div class="slider__container" data-multislide="true" data-step="4">
<div class="slider__item" >
<img src="assets/img/mountain/mela5.jpg" style="border:3px solid #b19777;" alt="" width="100%"  data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item" >
<img src="assets/img/mountain/mela6.jpg" style="border:3px solid #b19777;" alt="" width="100%"  data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item" >
<img src="assets/img/mountain/mela1.jpg" style="border:3px solid #b19777;" alt="" width="100%"  data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item">
<img src="assets/img/mountain/mela2.jpg" style="border:3px solid #b19777;" alt="" width="100%" data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item">
<img src="assets/img/mountain/mela3.jpg" style="border:3px solid #b19777;" alt="" width="100%" data-toggle="modal" data-target="#exampleModal">
</div>

<div class="slider__item">
<img src="assets/img/mountain/mela7.jpg" style="border:3px solid #b19777;" alt="" width="100%" data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item">
<img src="assets/img/mountain/mela8.jpg" style="border:3px solid #b19777;" alt="" width="100%" data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item">
<img src="assets/img/mountain/mela9.jpg" style="border:3px solid #b19777;" alt="" width="100%" data-toggle="modal" data-target="#exampleModal">
</div>
<div class="slider__item">
<img src="assets/img/mountain/mela10.jpg" style="border:3px solid #b19777;" alt="" width="100%" data-toggle="modal" data-target="#exampleModal">
</div>

</div>
</section>
     <!-- ========== Slider Parallax ========== -->
     

            <!-- <section>
            <div class="brand section-margin p-relative bg-white">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4  d-flex flex-column justify-content-center ">
                                <div class="box-title p-relative sm-mb-title">
                                    <h5 class="sub-heading mb-15 pb-15">Our Clients</h5>
                                    <h2 class="section-title mb-15 text-uppercase text-custom1">Builder <strong>We Work With</strong>
                                    </h2>
                                    <p class="max-w570 text-custom1">They live in different universes. Engaging in politics or IT,
                                        making cheese or
                                        baking the most delicious cookies in the world.</p>
                                </div>
                            </div>

                            <div class="col-lg-8">
                                <div class="brand-inner">
                                    <div class="brand-grid d-grid grid-md-3 grid-sm-2 d-grid-no-space">
                                        <div class="brand-item d-flex align-item-center text-center p-relative p-15">
                                            <div class="logo-box-inner">
                                                <a href="#">
                                                    <img class="cover-bg-img" src="https://sosinternational.in/img/projects/img/jurasic.jpg" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="brand-item d-flex align-item-center text-center p-relative p-15">
                                            <div class="logo-box-inner">
                                                <a href="#">
                                                    <img class="cover-bg-img" src="https://sosinternational.in/img/projects/prime.jpg" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="brand-item d-flex align-item-center text-center p-relative p-15">
                                            <div class="logo-box-inner">
                                                <a href="#">
                                                    <img class="cover-bg-img" src="https://sosinternational.in/img/projects/pride.jpg" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="brand-item d-flex align-item-center text-center p-relative p-15">
                                            <div class="logo-box-inner">
                                                <a href="#">
                                                    <img class="cover-bg-img" src="https://sosinternational.in/img/projects/homes.jpg" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="brand-item d-flex align-item-center text-center p-relative p-15">
                                            <div class="logo-box-inner">
                                                <a href="#">
                                                    <img class="cover-bg-img" src="https://sosinternational.in/img/projects/grande.jpg" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="brand-item d-flex align-item-center text-center p-relative p-15">
                                            <div class="logo-box-inner">
                                                <a href="#">
                                                    <img class="cover-bg-img" src="https://www.sosinternational.in/img/projects/homes.jpg " alt="">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->


              <!-- <section class="features v-dark-head">
                    <div class="list-features">
                
                        <div class="list-item">
                            <div class="item-content text-center">
                                <div class="icon mb-25">
                                    <img src="assets/img/services/1.png" alt="">
                                </div>
                                <h3 class="title-block text-uppercase">URBAN PLANNING</h3>

                                <div class="inner-divider"></div>

                                <div class="text-hover">
                                    <p class="max-w570">Lorem Ipsum is simply dummy text <br> of the printing and
                                        typesetting industry. Lorem Ipsum has been the industry's dummy text ever.</p>
                                </div>
                            </div>
                        </div>
                        <div class="item-bg cover-bg" data-image-src="assets/img/project/project1/1.jpg"
                            data-overlay="7">
                        </div>
                        
                        <div class="list-item active">

                            <div class="item-content text-center">
                                <div class="icon mb-25">
                                    <img src="assets/img/services/2.png" alt="">
                                </div>
                                <h3 class="title-block text-uppercase">INTERIOR DESIGN</h3>
                                <div class="inner-divider"></div>

                                <div class="text-hover">
                                    <p class="max-w570">Lorem Ipsum is simply dummy text <br> of the printing and
                                        typesetting industry. Lorem Ipsum has been the industry's dummy text ever.</p>
                                </div>
                            </div>
                        </div>
                        <div class="item-bg cover-bg" data-image-src="assets/img/project/project2/1.jpg"
                            data-overlay="7">
                        </div>
                        
                        <div class="list-item sm-mb-0">
                            <div class="item-content text-center">
                                <div class="icon mb-25">
                                    <img src="assets/img/services/3.png" alt="">
                                </div>
                                <h3 class="title-block text-uppercase">Decorations</h3>
                                <div class="inner-divider"></div>

                                <div class="text-hover">
                                    <p class="max-w570">Lorem Ipsum is simply dummy text <br> of the printing and
                                        typesetting industry. Lorem Ipsum has been the industry's dummy text ever.</p>
                                </div>
                            </div>
                        </div>
                        <div class="item-bg cover-bg" data-image-src="assets/img/project/project3/1.jpg"
                            data-overlay="7">
                        </div>
                      

                    </div>
                </section> -->

         
            </section>   
               

               



            
            </div>



            <section class="our-work dsn-swiper over-hidden"
                    data-dsn-option='{"slidesPerView":"auto","centeredSlides":false , "spaceBetween":60  }'>
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-lg-4 order-lg-2">
                                <div class="box-info mt-md-section">
                                    <div class=" p-relative sm-mb-title">
                                        <!-- <h5 class="sub-heading mb-15 pb-15">Clients Testimonial</h5> -->
                                        <h2 class="section-title text-uppercase mb-30">Our Happy <strong> Faces
                                                </strong></h2>
                                                <a  href="contact.php" class="main-btn link-custom mb-3 " >
                                                <span class="text">JOIN WITH US</span>
                                                <span class="line-btn line-btn-top-left"></span>
                                                <span class="line-btn line-btn-top-right"></span>
                                                <span class="line-btn line-btn-bottom-left"></span>
                                                <span class="line-btn line-btn-bottom-right"></span>
                                            </a>
                                                <!-- <a id="btnOpenForm" class="join_us_btn" href="">JOIN WITH US</a>  -->
                                        <!-- <p>To avoid your boss’s staring eye, you  </p> -->

                                            
                                    </div>


                                    <div class="dsn-pagination">
                                        <div class="swiper-prev slider-button-prev">
                                            <svg class="border-svg" xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 104 104">
                                                <defs>
                                                    <circle id="a" cx="52" cy="52" r="52" />
                                                    <mask x="0" y="0">
                                                        <path d="M0 0h104v104H0z" />
                                                        <use fill="#fff" xlink:href="#a" />
                                                    </mask>
                                                </defs>
                                                <use fill-opacity="0" stroke="#666" stroke-dasharray="4 6 4 6"
                                                    stroke-width="2" mask="url(#b)" xlink:href="#a" />
                                            </svg>

                                            <svg xmlns="http://www.w3.org/2000/svg" width="28.214" height="23.057"
                                                viewBox="0 0 28.214 23.057">
                                                <g fill="none" stroke="#fff" stroke-linecap="square" stroke-width="1.5">
                                                    <path d="M23.528 11.685h-20M16.685 19.528l8-8-8-8" />
                                                </g>
                                            </svg>
                                        </div>

                                        <div class="swiper-next slider-button-next">
                                            <svg class="border-svg" xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 104 104">
                                                <defs>
                                                    <circle id="d" cx="52" cy="52" r="52" />
                                                    <mask x="0" y="0">
                                                        <path d="M0 0h104v104H0z" />
                                                        <use fill="#fff" xlink:href="#a" />
                                                    </mask>
                                                </defs>
                                                <use fill-opacity="0" stroke="#666" stroke-dasharray="4 6 4 6"
                                                    stroke-width="2" mask="url(#b)" xlink:href="#a" />
                                            </svg>

                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28.214 23.057">
                                                <g fill="none" stroke="#fff" stroke-linecap="square" stroke-width="1.5">
                                                    <path d="M23.528 11.685h-20M16.685 19.528l8-8-8-8" />
                                                </g>
                                            </svg>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-8 ">
                                <div class="our-work-slider sm-dsn-container ">
                                    <div class="mask-bg"></div>
                                    <div class="swiper-container" dir="rtl">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide work-item">
                                                <div class="box-img">
                                                <video autoplay muted id="mute-video" loop playsinline preload="metadata">
                                                    <source src="assets/img/mountain/testimonials_a.mp4" type="video/mp4">
                                                </video>
                                                <div id="mute-video3">dfds</div>
                                                </div>
                                                <!-- <div class="text-holder">
                                                    <a class="link effect-ajax" href="project.html"></a>
                                                    <div class="text-wrapper">
                                                        <div class="metas d-inline-block mb-10">
                                                            <span>house</span>
                                                            <span>Architecture</span>
                                                        </div>

                                                        <h4 class="title-block text-uppercase sec-title">
                                                            Small modern house
                                                        </h4>
                                                    </div>
                                                </div> -->
                                            </div>

                                            <div class="swiper-slide work-item">
                                                <div class="box-img">
                                                <video autoplay  muted id="mute-video1" loop playsinline preload="metadata">
                                                    <source src="assets/img/mountain/testimonials_b.mp4" type="video/mp4">
                                                </video>
                                                </div>
                                                <!-- <div class="text-holder">
                                                    <a class="link effect-ajax" href="project-2.html"></a>
                                                    <div class="text-wrapper">
                                                        <div class="metas d-inline-block mb-10">
                                                            <span>house</span>
                                                            <span>Architecture</span>
                                                        </div>

                                                        <h4 class="title-block text-uppercase sec-title">Bloom Office
                                                            interior</h4>
                                                    </div>
                                                </div> -->
                                            </div>

                                            <div class="swiper-slide work-item">
                                                <div class="box-img">
                                                <video autoplay muted loop playsinline preload="metadata">
                                                    <source src="assets/img/mountain/testimonials_c.mp4" type="video/mp4">
                                                </video>
                                                </div>
                                                <!-- <div class="text-holder">
                                                    <a class="link effect-ajax" href="project-3.html"></a>
                                                    <div class="text-wrapper">
                                                        <div class="metas d-inline-block mb-10">
                                                            <span>house</span>
                                                            <span>Architecture</span>
                                                        </div>

                                                        <h4 class="title-block text-uppercase sec-title">Central Park
                                                        </h4>
                                                    </div>
                                                </div> -->
                                            </div>

                                            <div class="swiper-slide work-item">
                                                <div class="box-img">
                                                <video autoplay muted loop playsinline preload="metadata">
                                                    <source src="assets/img/mountain/testimonials_a.mp4" type="video/mp4">
                                                </video>
                                                </div>
                                                <!-- <div class="text-holder">
                                                    <a class="link effect-ajax" href="project-4.html"></a>
                                                    <div class="text-wrapper">
                                                        <div class="metas d-inline-block mb-10">
                                                            <span>living</span>
                                                            <span>Architecture</span>
                                                        </div>

                                                        <h4 class="title-block text-uppercase sec-title">Small modern
                                                            house</h4>
                                                    </div>
                                                </div> -->
                                            </div>

                                            <div class="swiper-slide work-item">
                                                <div class="box-img">
                                                <video autoplay muted loop playsinline preload="metadata">
                                                    <source src="assets/img/mountain/testimonials_b.mp4" type="video/mp4">
                                                </video>
                                                </div>
                                                <!-- <div class="text-holder">
                                                    <a class="link effect-ajax" href="project-5.html"></a>
                                                    <div class="text-wrapper">
                                                        <div class="metas d-inline-block mb-10">
                                                            <span>living</span>
                                                            <span>Architecture</span>
                                                        </div>

                                                        <h4 class="title-block text-uppercase sec-title">Living room
                                                            design</h4>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>


                <div class='popup-onload'>
   <div class='cnt223'>
      <a href='' class='close1'>X</a>
      <div class="container my-5">
         <div class="row">
            <div class="col-md-6 p-0">
               <img src="assets/img/project/project3/3.jpg" alt="" style="height:500px;">
            </div>
            <div class="col-md-6 custom-col-contact1">
               <form  class="form w-100 mt-50" method="post" action="#" novalidate="true">
                  <div class="messages"></div>
                  <div class="input__wrap controls row">
                     <div class="col-md-6 form-group">
                        <div class="entry-box">
                           <input id="form_name" type="text" name="name" placeholder="What's Your Name" required="required" data-error="name is required.">
                        </div>
                        <div class="help-block with-errors"></div>
                     </div>
                     <div class="col-md-6 form-group">
                        <div class="entry-box">
                           <input id="form_email" type="email" name="email" placeholder="Your Email" required="required" data-error="Valid email is required.">
                        </div>
                        <div class="help-block with-errors"></div>
                     </div>
                     <div class="col-md-6 form-group">
                        <div class="entry-box">
                           <input id="form_email" type="number" name="email" placeholder="Your Number" required="required" data-error="Valid email is required.">
                        </div>
                        <div class="help-block with-errors"></div>
                     </div>
                     <div class="col-md-6 form-group">
                        <div class="entry-box">
                           <input id="form_email" type="email" name="email" placeholder="Your Email" required="required" data-error="Valid email is required.">
                        </div>
                        <div class="help-block with-errors"></div>
                     </div>
                     <div class="col-md-12 form-group">
                        <section class="bg-diffrent">
                           <div class="container">
                              <div class="row justify-content-center">
                                 <!-- <div class="col-xl-12"> -->
                                 <div class="file-upload-contain">
                                    <input id="multiplefileupload" type="file" accept=".jpg,.gif,.png" multiple />
                                 </div>
                                 <!-- </div> -->
                              </div>
                           </div>
                        </section>
                     </div>
                     <div class="col-md-12 text-center">
                        <div class="image-zoom w-auto d-inline-block move-circle inner-btn v-dark-head">
                           <input type="submit" value="Submit" class="dsn-btn v-dark text-uppercase disabled">
                           <div class="icon-circle"></div>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

  <script>
 
  

 </script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
 
 <script>
 $(function(){
   
 var overlay = $('<div id="overlay"></div>');
 $('#btnOpenForm').click(function(){
 overlay.show();
 overlay.appendTo(document.body);
 
 $('.popup-onload').show();
 return false;
});
 $('.close1').click(function(){
   
 $('.popup-onload').hide();
 overlay.appendTo(document.body).remove();
 return false;
 });
 $('.x').click(function(){
 $('.popup').hide();
 overlay.appendTo(document.body).remove();

 return false;
 });
 });

    </script>
<script>
$("video").prop('muted', true);

$("#mute-video").click( function (){
    if( $("video").prop('muted', true) )
    {
        $("video").prop('muted', false);
    }

    else {
    $("#mute-video").prop('muted', false);

    }

});
   
</script>

<?php include("include/footer.php");?>
