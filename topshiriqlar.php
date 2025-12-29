<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forma</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container-fluid">
    <br>
    <h4 class="text-center"><b>Izoh qoldirish oynasi</b></h4>
    <form action="check.php" method="post" enctype="multipart/form-data">
        <div class="row g-3 container-fluid">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="a" class="form-label"><b>Foydalanuvchi:</b></label>
                <input type="text" name="a" id="a" class="form-control">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="b" class="form-label"><b>Kantent nomi:</b></label>
                <input type="text" name="b" id="b" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="e" class="form-label"><b>Email:</b></label>
                <input type="data" name="e" id="e" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Izoh turi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Ijobiy</option>
                    <option value="ayol" >Salbiy</option>
                    <option value="ayol" >Betaraf</option>
                </select>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Izoh:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="h" class="form-label"><b>Qo'shimcha fayl:</b></label>
                <input type="file" name="h" id="h" class="form-control" accept = "image/*" >
            </div>
            <div class="col-12 col-sm-6 col-md-12 text-center">
                <button type="submit" class="btn btn-primary mt-2">Bazaga qo'shish</button>
            </div>
        </div>
    </form>
    <br>
    <h4 class="text-center"><b>Germaniyada o'qishga ariza berish</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Diplomi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Til sertifikati:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <b>Qaysi tilni bilishi:</b>
                <br>
                <input type="radio" name="b" id="b" > <label> Nemis</label>
                <br>
                <input type="radio" name="b" id="b" > <label> Ingliz</label>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>
            <div class="col-sm-6 col-md-8">
                <label for="a1" class="form-label"><b>Bog'lanish uchun elektron pochtasi</b></label>
                <input type="email" name="h" id="a1" class="form-control" >
            </div>          
            <div class="col-12 col-sm-6 col-md-4 text-center">
                <button type="submit" class="btn btn-primary mt-4"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="mb-3 text-center">Loyiha fayllarini yuklash</h4>
    <form action="upload_project.php" method="post" enctype="multipart/form-data">
            <div class="row g-3 container-fluid">
                <div class="col-sm-4">
                    <label for="project_name" class="form-label"><b>Loyiha Nomi:</b></label>
                    <input type="text" id="project_name" name="project_name" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="project_file" class="form-label"><b>Loyiha Fayli:</b></label>
                    <input type="file" id="project_file" name="project_file" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="budget" class="form-label"><b>Byudjet:</b></label>
                    <input type="number" id="budget" name="budget" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="deadline" class="form-label"><b>Tugallanish Sanasi:</b></label>
                    <input type="date" id="deadline" name="deadline" class="form-control" required>
                </div>
                <div class="col-sm-8">
                    <label for="description" class="form-label"><b>Tavsif:</b></label>
                    <textarea id="description" name="description" class="form-control" rows="1" required></textarea>
                </div>
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary mt-1">Yuborish</button>
                </div>
            </div>
    </form>
    <br>
    <h4 class="mb-3 text-center"> Ish taklifini yuborish</h4>
    <form action="upload_form3.php" method="post" enctype="multipart/form-data" class="mb-5">       
            <div class="row g-3 container-fluid">
                <div class="col-sm-4">
                    <label for="job_title3" class="form-label"><b>Lavozim nomi:</b></label>
                    <input type="text" id="job_title3" name="job_title" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="company_name3" class="form-label"><b>Ish beruvchi tashkilot:</b></label>
                    <input type="text" id="company_name3" name="company_name" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="salary3" class="form-label"><b>Maosh:</b></label>
                    <input type="number" id="salary3" name="salary" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="location3" class="form-label"><b>Joylashuv:</b></label>
                    <input type="text" id="location3" name="location" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="profile_photo" class="form-label"><b>Shartnoma fayli</b></label>
                    <input type="file" id="profile_photo" name="profile_photo" class="form-control" accept="image/*" required>
                </div>
                <div class="col-12 col-sm-4 text-center">
                    <button type="submit" class="btn btn-primary mt-4">Yuborish</button>
                </div>
            </div>
    </form>
    <br>
    <h4 class="text-center"> Ariza qoldirish oynasi</h4>
    <form>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="a" class="form-label"><b>Arizachi:</b></label>
                <input type="text" name="a" id="a" class="form-control">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="b" class="form-label"><b>Ariza mavzusi:</b></label>
                <input type="text" name="b" id="b" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="h" class="form-label"><b>Ariza fayli:</b></label>
                <input type="file" name="h" id="h" class="form-control" accept = "image/*" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="h" class="form-label"><b>Arizachi obyektivkasi:</b></label>
                <input type="file" name="h" id="h" class="form-control" accept = "image/*" >
            </div>
            <div class="col-12 col-sm-12 col-md-4">
                <label for="g" class="form-label"><b>Qo'shimcha izohlar:</b></label>
                <textarea id="g" class="form-control" rows="3"> </textarea>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="e" class="form-label"><b>Javob yuborish uchun email:</b></label>
                <input type="data" name="e" id="e" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-12 text-center">
                <button type="submit" class="btn btn-primary ">Arizani yuborish</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Estalik Fotolavhalar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Fotolavha:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>Fotolavha olingan kun:</b></label>
                <input type="date" name="h" id="a11" class="form-control" >
            </div>
            <b>Fotolavha turi:</b>
            <div class="col-12 col-sm-4 col-md-4">
                <input type="radio" name="b" id="b" > <label><b> Oila davrasida </b></label>
            </div>
            <div class="col-12 col-sm-4 col-md-4">
                <input type="radio" name="b" id="b" > <label><b> Do'stlar davrasida </b></label>
            </div>
            <div class="col-12 col-sm-4 col-md-4">
                <input type="radio" name="b" id="b" > <label><b> Ish jarayonida </b></label>
            </div>
            <div class="col-12 col-sm-6 col-md-6">
                <label for="g" class="form-label"><b>Fotolavhaga izohlar:</b></label>
                <textarea id="g" class="form-control" rows="3"> </textarea>
            </div>
            
            <div class="col-12 col-sm-6 col-md-6 text-center">
                <button type="submit" class="btn btn-primary  mt-5 ">Fotolavhalarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <br>
    <h4 class="text-center"><b>Tarjima adabiyotlar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Adabiyot nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>Adabiyot mualliflari:</b></label>
                <input type="text" name="h" id="a11" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Asl fayl:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Tarjima fayl:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>            
            <div class="col-12 col-sm-12 col-md-4">
                <label for="g" class="form-label"><b>Annotatsiya:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>            
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary  mt-4" >Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <br>
    <h4 class="text-center"><b>Daromadlar va xarajatlari </b></h4>
    <form>
        <div class="row g-3 container-fluid">
            
            <div class="col-12 col-sm-6 col-md-4">
                <b>Kirim-chiqim turi:</b>
                <br>
                <input type="radio" name="b" id="b" > <label> Daromad</label>
                <br>
                <input type="radio" name="b" id="b" > <label> Xarajat</label>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Qancha:</b></label>
                <input type="number" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Sana:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>Kvitansiya:</b></label>
                <input type="file" name="h" id="a11" class="form-control" >
            </div>
            
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Qo'shimcha izohlar:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>            
            <div class="col-12 col-sm-6 col-md-4 text-center">
                <button type="submit" class="btn btn-primary mt-4" >Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <br>
    <h4 class="text-center"><b>Eslatmalar </b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <b>Eslatma turi:</b>
            <div class="col-12 col-sm-4 col-md-4">
                <input type="radio" name="b" id="b" > <label> Vazifa</label>
            </div>
            <div class="col-12 col-sm-4 col-md-4">
                <input type="radio" name="b" id="b" > <label> Bayram</label>
            </div>
            <div class="col-12 col-sm-4 col-md-4">
                <input type="radio" name="b" id="b" > <label> Boshqa</label>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Eslatma qo'yilgan sana:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Bajarish sanasi:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>Qo'shimcha ma'lumotlar uchun fayl yuklash:</b></label>
                <input type="file" name="h" id="a11" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <label for="g" class="form-label"><b>Qo'shimcha izohlar:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>            
            <div class="col-12 col-sm-12 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary  mt-4">Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <br>
    <h4 class="text-center"><b>Men o'qigan kitoblar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Kitob nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Kitob muallifi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label">Kitob janri:</label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Tarixiy</option>
                    
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Qiziqarlilik darajasi:</b></label>
                <input type="range" name="h" id="a1"  >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>O'qigan yilim:</b></label>
                <input type="year" name="h" id="a11" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Kitob fayli:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-6">
                <label for="g" class="form-label"><b>Izohlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>
            
            <div class="col-12 col-sm-6 col-md-6 text-center">
                <button type="submit" class="btn btn-primary mt-5"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Kompyuter dasturlari</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Dastur nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Dastur ikonkasi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label">Operatsion sistema:</label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Windoows 64 razr.</option>
                    
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Dastur fayli</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlari:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary " style="margin-top:40px;"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Men yoqtirgan qo'shiqlar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Qo'shiq nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Muallif:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Qo'shiq fayli</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label">Qo'shiq janri:</label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Klassik</option>    
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Yoqimlilik darajasi</b></label>
                <input type="range" name="h" id="a1" >
            </div>           
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary " style="margin-top:8px;"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
        <h4 class="text-center"><b>Sotuvdagi avtomabillar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Avtomabil nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Avtomabil kitobchasi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Avtomabil rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Rangi</b></label>
                <input type="color" name="h" id="a1" class="form-control">
            </div> 
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Narxi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>          
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary " style="margin-top:30px;"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Sotuvdagi Uylar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Xonadon manzili:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Xonodon rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Xonodon kadastri:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Xonadon turi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Ko'p qavatli</option>
                    
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Narxi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>          
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary " style="margin-top:30px;"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Mening o'quvchilarim</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Dars bergan yillarim:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label">Bilimi:</label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >A'lo</option>
                    
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label">Qo'shimcha ma'lumotlar:</label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>          
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary " style="margin-top:30px;"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Ishga ariza berish</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Obyektivkasi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Diplomi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Bog'lanish uchun elektron pochtasi</b></label>
                <input type="email" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>          
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary "> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Mehmonxonadan xona buyurtma qilish</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Pasport seriyasi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Kelish vaqti:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ketish vaqti:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Xona turi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Bir kishilik, balkonli</option>
                    
                </select>
            </div>  
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Elektron pochtasi</b></label>
                <input type="email" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Chet elliklar uchun viza ma'lumotlari:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>          
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary mt-5"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Abiturient ma'lumotlarini kiritish</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Fan:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Matematika</option>   
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>O'qishni boshlash vaqti:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Telefon raqami:</b></label>
                <input type="email" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ota onasi telefoni raqami:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>        
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary "> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center">Savol va taklif qoldirish oynasi</h4>
    <form >
        <div class="row container-fluid">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="a" class="form-label"><b>Foydalanuvchi:</b></label>
                <input type="text" name="a" id="a" class="form-control">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="b" class="form-label"><b>Taklif mazmuni:</b></label>
                <input type="text" name="b" id="b" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="e" class="form-label"><b>Email:</b></label>
                <input type="data" name="e" id="e" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Javob olish turi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Javob kerak</option>
                    <option value="ayol" >Salbiy</option>
                    <option value="ayol" >Betaraf</option>
                </select>
            </div>
            <div class="col-12 col-sm-12 col-md-4">
                <label for="g" class="form-label"><b>Savol yoki taklif:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="h" class="form-label"><b>Qo'shimcha fayl:</b></label>
                <input type="file" name="h" id="h" class="form-control" accept = "image/*" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <button type="submit" class="btn btn-primary ps-20 mt-4">Bazaga qo'shish</button>
            </div>
        </div>
    </form>
    <br>
    <h4 class="mb-3 text-center">Topshiriqlarni yuklash</h4>
    <form action="upload_project.php" method="post" enctype="multipart/form-data">
            <div class="row g-3 container-fluid">
                <div class="col-sm-4">
                    <label for="project_name" class="form-label"><b>Topshiriq Nomi:</b></label>
                    <input type="text" id="project_name" name="project_name" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="project_file" class="form-label"><b>Topshiriq Fayli:</b></label>
                    <input type="file" id="project_file" name="project_file" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="budget" class="form-label"><b>Maksimal baho:</b></label>
                    <input type="number" id="budget" name="budget" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="deadline" class="form-label"><b>Topshiriq muddati:</b></label>
                    <input type="date" id="deadline" name="deadline" class="form-control" required>
                </div>
                <div class="col-sm-6">
                    <label for="description" class="form-label"><b>Izoh:</b></label>
                    <textarea id="description" name="description" class="form-control" rows="1" required></textarea>
                </div>
                <div class="col-12 col-sm-2 text-center">
                    <button type="submit" class="btn btn-primary mt-4">Yuborish</button>
                </div>
            </div>
    </form>
    <br>
    <h5 class="mb-3 text-center"> Reklama</h5>
    <form action="upload_form3.php" method="post" enctype="multipart/form-data" class="mb-5">       
            <div class="row g-3 container-fluid">
                <div class="col-sm-6 col-md-4">
                    <label for="job_title3" class="form-label"><b>Reklama nomi:</b></label>
                    <input type="text" id="job_title3" name="job_title" class="form-control" required>
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="company_name3" class="form-label"><b>Kompaniya Nomi:</b></label>
                    <input type="text" id="company_name3" name="company_name" class="form-control" required>
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="salary3" class="form-label"><b>Reklama narxi:</b></label>
                    <input type="number" id="salary3" name="salary" class="form-control" required>
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="location3" class="form-label"><b>Reklama boshlanish sanasi:</b></label>
                    <input type="date" id="location3" name="location" class="form-control" required>
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="location3" class="form-label"><b>Reklama tugash sanasi:</b></label>
                    <input type="date" id="location3" name="location" class="form-control" required>
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="profile_photo" class="form-label"><b>Reklama fayli</b></label>
                    <input type="file" id="profile_photo" name="profile_photo" class="form-control" accept="image/*" required>
                </div>
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary mt-1">Ma'lumotlarni saqlash</button>
                </div>
            </div>
    </form>
    <br>
    <h5 class="mb-3 text-center">Avto Jarima</h5>
    <form action="upload_form3.php" method="post" enctype="multipart/form-data" class="mb-5">       
            <div class="row g-3 container-fluid">
                <div class="col-sm-4">
                    <label for="job_title3" class="form-label"><b>Avtomabil raqami:</b></label>
                    <input type="text" id="job_title3" name="job_title" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="salary3" class="form-label"><b>Jarima narxi:</b></label>
                    <input type="number" id="salary3" name="salary" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="location3" class="form-label"><b>Jarimaga tortilgan sana:</b></label>
                    <input type="date" id="location3" name="location" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="location3" class="form-label"><b>Jarimani to'lagan sana:</b></label>
                    <input type="date" id="location3" name="location" class="form-control" required>
                </div>
                <div class="col-sm-4">
                    <label for="profile_photo" class="form-label"><b>Kvitansiya fayli</b></label>
                    <input type="file" id="profile_photo" name="profile_photo" class="form-control" accept="image/*" required>
                </div>
                <div class="col-sm-4 text-center">
                    <button type="submit" class="btn btn-primary mt-4">Ma'lumotlarni saqlash</button>
                </div>
            </div>
    </form>
    <br>
    <h4 class="text-center"> Xabar qoldirish oynasi</h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="a" class="form-label"><b>Xabar qoldiruvchi:</b></label>
                <input type="text" name="a" id="a" class="form-control">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="b" class="form-label"><b>Xabar mazmuni:</b></label>
                <input type="text" name="b" id="b" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="e" class="form-label"><b>Xabar qoldiruvchi email:</b></label>
                <input type="data" name="e" id="e" class="form-control" >
            </div>
            <div class="col-12 col-sm-12 col-md-12">
                <label for="g" class="form-label"><b>Xabar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <label for="h" class="form-label"><b>Qo'shimcha fayl:</b></label>
                <input type="file" name="h" id="h" class="form-control" accept = "image/*" >
            </div>          
            
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary  mt-4">Xabarni yuborish</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Videolavhalar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Videolavha:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>Videolavha olingan kun:</b></label>
                <input type="date" name="h" id="a11" class="form-control" >
            </div>
            <b>Videolavha mazmuni:</b>
            <div class="col-12 col-sm-3 col-md-4">
                <input type="radio" name="b" id="b" > <label> Oila davrasida</label>
            </div>
            <div class="col-12 col-sm-3 col-md-4">
                <input type="radio" name="b" id="b" > <label> Do'stlar bilan</label>
            </div>
            <div class="col-12 col-sm-3 col-md-4">
                <input type="radio" name="b" id="b" > <label> Ish jarayonida</label>
            </div>
            <div class="col-12 col-sm-3 col-md-4">
                <input type="radio" name="b" id="b" > <label> Boshqa</label>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="g" class="form-label"><b>Videolavhaga izohlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary  mt-5 " style="margin-left:40px;">Videolavhani yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Yutuqlarim</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Yutuq nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a11" class="form-label"><b>Yutuqqa erishilgan vaqt:</b></label>
                <input type="date" name="h" id="a11" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Yutuq sertifikati fayli:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Foto yoki videolavhalar:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>            
            <div class="col-12 col-sm-12 col-md-4">
                <label for="g" class="form-label"><b>Izoh:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>            
            <div class="col-12 col-sm-12 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary  mt-4" >Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Taom buyurtma qilish</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Manzil:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Buyurtma vaqti:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Yetkazish vaqti:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>To'lov turi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Oldindan</option>
                </select>
            </div>  
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Kvitansiya fayli:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>          
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary mt-5"> Buyurtmani yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Restarandan joy buyurtma qilish</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Restaran nomi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Buyurtmachi ismi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Odamlar soni:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Buyurtma vaqti:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Dastlabki to'lov miqdori:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div> 
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Kvitansiya fayli:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>          
            <div class="col-12 col-sm-12 col-md-4 text-center">
                <button type="submit" class="btn btn-primary mt-5"> Buyurtmani yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Yangiliklar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Muallif</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Yangilik tayyorlangan vaqt:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Turi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Jahon</option>  
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Fotolavha:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <label for="g" class="form-label"><b>Yangilik matni:</b></label>
                <textarea id="g" class="form-control" rows="1"> </textarea>
            </div>          
            <div class="col-12 col-sm-6 col-md-12 text-center"">
                <button type="submit" class="btn btn-primary mt-1"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Maktab O'qituvchilari ro'yxati</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Ism Familiyasi</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Rasmi:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Tug'ilgan yili:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Toifasi:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Oliy</option>                   
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Toifa sertifikati:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Dars beradigan fani:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Matemtika</option>                    
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <label for="g" class="form-label"><b>Qo'shimcha ma'lumotlar:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>          
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary mt-5"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <h4 class="text-center"><b>Ma'noli so'zlar</b></h4>
    <form>
        <div class="row g-3 container-fluid">
            <div class="col-12 col-sm-12 col-md-8">
                <label for="g" class="form-label"><b>Ma'noli so'z matni:</b></label>
                <textarea id="g" class="form-control" rows="2"> </textarea>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Muallifi:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Manba:</b></label>
                <input type="text" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>O'qigan vaqtim:</b></label>
                <input type="date" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Mos rasm fayl:</b></label>
                <input type="file" name="h" id="a1" class="form-control" >
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label"><b>Maqsad:</b></label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" >Motivatsiya</option>                   
                </select>
            </div>
            <div class="col-sm-6 col-md-4">
                <label for="a1" class="form-label"><b>Muhimlik darajasi:</b></label>
                <input type="range" name="h" id="a1">
            </div>
            <div class="col-12 col-sm-6 col-md-4 text-center"">
                <button type="submit" class="btn btn-primary mt-4"> Ma'lumotlarni yuklash</button>
            </div>
        </div>    
    </form>
    <br>
    <br>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

