<?php  

include_once "./layouts/header.php";

?>

<style>
        body {
            background-color: #f8f9fa;
            padding-top: 50px;
        }
        .form-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #0062ff;
            border: none;
            padding: 10px 25px;
        }
        .btn-primary:hover {
            background-color: #004cc4;
        }
    </style>




        <body>
                <div class="container mb-5">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="card form-card p-4">
                                <h2 class="text-center mb-4">Submit Your Profile</h2>
                                
                    <form id="jobForm" action="../controller/banner_store.php" method="POST" enctype="multipart/form-data">
                    
                            <div class="row ">
                                <div class="col-md-3 mb-3">
                                    <label for="job_type" class="form-label">Job Type</label>
                                    <select class="form-select" id="job_type" name="job_type">
                                        <option selected>Choose...</option>
                                        <option value="full-time">Full-time</option>
                                        <option value="part-time">Part-time</option>
                                        <option value="contract">Contract</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="motto_title" class="form-label">Motto</label>
                                    <input type="text" class="form-control" id="motto_title" name="Motto" placeholder="e.g. Innovation First">
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                    <label for="motto_title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="motto_title" name="title" placeholder="e.g. Innovation First">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="short_description" class="form-label">Short Description</label>
                                <textarea class="form-control" id="short_description" name="short_description" rows="2" placeholder="Briefly describe yourself..."></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="cta" class="form-label">CTA Text</label>
                                    <input type="text" class="form-control" id="cta" name="cta_text" placeholder="e.g. Hire Me">
                                </div>
                                <div class="col-md-6">
                                    <label for="cta_link" class="form-label">CTA Link</label>
                                    <input type="url" class="form-control" id="cta_link" name="cta_link" placeholder="https://example.com">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="experience" class="form-label">Experience (Years)</label>
                                    <input type="number" class="form-control" id="experience" name="experience" placeholder="e.g. 5">
                                </div>
                                <div class="col-md-6">
                                    <label for="projects" class="form-label">Projects Completed</label>
                                    <input type="number" class="form-control" id="projects" name="projects" placeholder="e.g. 12">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="client" class="form-label">Previous Client</label>
                                <input type="text" class="form-control" id="client" name="client" placeholder="e.g. Acme Corp">
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="cv" class="form-label">Upload CV (PDF)</label>
                                    <input class="form-control" type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" >
                                    <span class= "text-danger"><?=$_SESSION['form_errors']['cv_error'] ?? '' ?></span>
                                </div>
                                <div class="col-md-6">
                                    <label for="image" class="form-label">Profile Image</label>
                                    <input class="form-control" type="file" id="image" name="image" accept="image/*">
                                    <span class= "text-danger"><?=$_SESSION['form_errors']['image_error'] ?? ''?></span>                                    
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Submit Application</button>
                            </div>

                </form>
                            </div>
                        </div>
                    </div>
                </div>
          </body>


<?php  

include_once "./layouts/footer.php";

?>