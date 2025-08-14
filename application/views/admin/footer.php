
<style>
    .social-icons a
    {
        margin-right:10px;
    }
    
    .jBamDn {
    padding-left: 8px;
    flex: 1 1 0%;
    }
    footer
    {
        padding:40px 0px 0px 0px;
    }
    .subfooter
    {
        margin-top:0px;
    }
    .hidden-call
    {
        display:none;
    }
    .dwAhtN
    {
        display:flex;
        align-items:center;
        margin-bottom:10px;
    }
    .jSYvfE
    {
        padding:0px;
        margin:0px;
    }
    .fZwugx
    {
        margin-bottom:15px;
    }
    .jBamDn
    {
        margin-bottom:0px;
    }
    @media screen and (max-width: 600px) 
    {
        .hidden-call
        {
            display:flex;
            background-size: cover;
            position: fixed;
            bottom: 0px;
            width: 100%;
            right: 10px;
        }
            .dwAhtN {
        font-size: 12px;
        font-weight: 700;
        line-height: 16px;
        letter-spacing: 0px;
        }
    }
</style>

<!-- Footer -->
<footer class="text-lg-start bg-footer">
        
      <section class="fot-pd">
        <div class="container text-md-start">
         
          <div class="row mt-3">
         
          

            <div class="col-md-4 col-lg-4 col-xl-4  mb-md-0 mb-4">
              
              <h6 class="text-uppercase fw-bold mb-4">
                What’s Your Problem?
              </h6>
              
              <p class="res-p">If you have a consumer problem, please contact our team at Stubhub Advocacy through this form. We’re always here to help. Our help is free.</p>
              <a href="<?php echo base_url()?>index.php/home/help" class="btn btn-outline-dark mb-4">Get Help</a>
            </div>
    
            <div class="col-md-4 col-lg-4 col-xl-4  mb-md-0 mb-4">
              
              <h6 class="text-uppercase fw-bold mb-4">
                 Our Newsletter
              </h6>
              
              <p class="res-p">Check out Stubhub Advocacy Today, our free, daily newsletter with links to your favorite commentary, tips and news about consumer advocacy. Did we mention it's free?</p>
              <a href="<?php echo base_url()?>index.php/home/newsletter" class="btn btn-outline-dark mb-4">Sign Up</a>
            </div>
            
          
    
            
            <div class="col-md-4 col-lg-4 col-xl-4  mb-md-0 mb-4">
              
              <h6 class="text-uppercase fw-bold mb-4">
                What's This Site?
              </h6>
              
              <p class="res-p">The Stubhub Report is a consumer news site supported by Stubhub Advocacy, a nonprofit organization that offers free advice and advocacy for consumers.</p>
              <a href="<?php echo base_url()?>index.php/home/corporate" class="btn btn-outline-dark mb-4">Join us</a>
            </div>
            
          </div>
         
        </div>
      </section>
      


     
      <div class="text-center footer-text">
          Copyright @ 2025 Stubhub| Privacy Policy.
      </div>
     
    </footer>
  
  
   
  
  <!-- <div class="row hidden-call">
      <a href="tel:+1000-000-0000" style="width:100%; padding:10px; background-color:#242424; border:0px; color:white; text-align:center; " >
          <div class="col-sm-6" style="width:45%; float:left;">
              <button style="width:100%; background-color:#48dc48; font-size:18px; color: white; type="button" class="btn" ><i style="" class="fa fa-phone faa-ring animated  "></i>Call Now</button>
          </div>
          <div class="col-sm-6" style="width:45%; float:right;">
            <button style="width: 100%;background-color: #ce3131; font-size: 18px;   color: white;" type="button" class="btn ">Book Now</button>
          </div>
      </a>
  </div> -->
  
<script src="<?=base_url()?>assets/js/jquery.min.js"></script>
<script src="<?= base_url()?>assets/js/custom.js"></script>
<script src="<?= base_url()?>assets/js/bootstrap.bundle.min.js" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    jQuery("#owl-1").owlCarousel({
        autoplay: true,
        lazyLoad: true,
        loop: true,
        margin: 0,
        responsiveClass: true,
        autoHeight: false,
        autoplayTimeout: 3000,
        smartSpeed: 800,
        nav: false,
        responsive: {
            0: {
                items: 1
            },
            350: {
                items: 1
            },
            600: {
                items: 1
            },
            768: {
                items: 1
            },
            1024: {
                items: 1
            }

            // 1366: {
            //     items: 4
            // }
        }
    });
    </script>
</body>
</html>