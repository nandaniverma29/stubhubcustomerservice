<style>
        .banner-content h1
        
        {
            font-weight:700;
            color:white;
        }
    </style>

<section class="banner-tems text-center" style="background:url('<?php echo base_url();?>assets/images/concert.jpg') no-repeat; background-size:cover; background-position:center; padding:80px 0px;">
    <div class="container">
        <div class="banner-content">
            <h1>Art & Theater</h1>
        </div>
    </div>
</section>


<section class="section-home">
  <div class="container">
    <div class="row">
      <h2 class="section_heading">Art & Theather</h2>
    </div>
    <div class="row">
      <?php if(!empty($users)) { foreach($users as $user) { if($user['category_type']=='Art & Theather'){ ?>
      <div class="col-md-4 mt-3">
        <div class="card" >
          <img src="https://admin.fastertick.com/uploads/<?= $user['images'] ?>" class="card-img-top img-fluid fit_img" alt="...">
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><?=$user['name']?></li>            
          </ul>  
          <div class="card-body">
            <a href="<?php echo base_url().'index.php/home/event/'.$user['id'];?>" class="card-link btn btn-outline-primary">Book Now</a>            
          </div>
        </div>
      </div>
      <?php } } } else { ?>
        <?php echo "Not Found" ?>
      <?php } ?>
    </div>
  </div>
</section>