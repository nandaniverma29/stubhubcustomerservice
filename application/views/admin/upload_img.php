<div class="container">
    <form action="<?php echo base_url() ?>index.php/home/img_up" method="post" enctype="multipart/form-data">
      <div class="form-group" >
        <label for="exampleInputEmail1">Email address</label>
        <input type="file" class="form-control" id="exampleInputEmail1" name-"files" aria-describedby="emailHelp" placeholder="Enter email">
        
      </div>
      <div class="form-group">
        <label for="exampleInputPassword1">Password</label>
        <input type="file" class="form-control" id="exampleInputPassword1" name-"files_2" placeholder="Password">
      </div>
      <div class="form-group">
        <label class="" for="exampleCheck1">Check me out</label>
        <input type="file" class="form-control" name="files_3" id="exampleCheck1">
      </div>
      <button type="submit" class="btn btn-primary mt-2">Submit</button>
    </form>
</div>