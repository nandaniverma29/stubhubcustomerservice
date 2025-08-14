    <style>
        .bg1{
            padding:50px 20px;
        }
        .new-ban-1
        {
            padding: 150px 0px;
            background-size: cover;
            background-position: bottom;
        }
    </style>    
    
    <section class="new-ban-1" style="background: linear-gradient(90deg, rgba(0,0,0,0.4766281512605042) 0%, rgba(0,0,0,0.5354516806722689) 48%), url('https://admin.fastertick.com/uploads/<?= $user['images'] ?>'); background-size:cover;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center">
                        <h2 class="section-title-h4 text-white m-0">GET YOUR TICKET</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg1">
        <div class="container">
            <div class="row">
                <?php if(!empty($users_2)) { foreach($users_2 as $user) { ?>
                <div class="col-md-4 mt-2">
                    <div class="card">
                        <img src="https://admin.fastertick.com/uploads/<?= $user['images'] ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?=$user['ename']?></h5>                            
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><b>Price:</b> <?='$'.$user['price']?></li>
                            <li class="list-group-item"><b>Date:</b> <?=$user['date']?></li>
                            <li class="list-group-item"><b>Location:</b> <?=$user['location']?></li>
                        </ul>
                        <div class="card-body">
                            <a href="<?php echo base_url().'index.php/home/book/'.$user['id'];?>" class="card-link btn btn-outline-primary">Book Now</a>                            
                        </div>
                    </div>
                </div>
                <?php } } else { ?>
                    <?php echo "Not Found" ?>
                <?php } ?>
            </div>
        </div>
    </section>
