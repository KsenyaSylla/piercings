<!doctype html>
<html lang="ru">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Fontawesome -->
    <script src="https://kit.fontawesome.com/599e8c3212.js" crossorigin="anonymous"></script>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    
    <style>
      .container {
        padding-right: 0px;
        padding-left: 0px;
      }
      .container_for_maps {
        padding-right: 15px;
      }
      .btn .btn-primary .btn-lg .active {
        color: #4e555b;
        background-color: #99f2ee; 
      }
      
      .navbar-dark .navbar-nav .nav-link {
        color: #99f2ee;
      }
      .navbar-dark .navbar-nav .nav-link:hover {
        color: #5cd7f6;
        text-decoration: underline;
      }
      a:-webkit-any-link{
        color: #99f2ee;
      }
      a:hover {
        color: #5cd7f6;
      }
      .footer {
        background: #343a40;
        color: white;
        
      }
      .d-block {
        height: 100%;
      }
      .ksenya {
        width: 100%;
      }
      .yandex_map {
        width: 100%;
      }
    </style>
    <title>NATOIRE</title>
  </head>
  <body>
      <!--================ Start Header Menu Area =================-->
  <div>   
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-dark" id="navbar">
      <a class="navbar-brand" href="#">Natoire</a> <!--Хотелось бы сюда воткнуть лого. Переводит на главную страницу -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item">
            <a class="nav-link" href="natoire">Главная<span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Обо мне</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="http://natoire.ru/piercing">Пирсинг</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="http://natoire.ru/jewelry">Украшения</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="http://natoire.ru/price">Цены на проколы</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="http://natoire.ru/contacts">Контакты</a>
          </li>
        </ul>
        <a href="#" class="btn btn-info active d-flex justify-content-end" role="button" aria-pressed="true">Личный кабинет</a>
      </div>
    </nav>
  </div> 
    	<!--================ End Header Menu Area =================-->
  <div class="mt-5 pt-1">    
	    <?= $content;  ?>
	</div>    
	   <!-- кнопка записи -->
	    <div class="fixed-bottom ml-5 mb-5">
		    <a href="http://natoire.ru/calendar" class="btn btn-info btn-lg active" role="button" aria-pressed="true">Записаться на пирсинг</a>
		  </div>
	   <!-- кнопка записи -->
	      
	    <!--================ Start footer Area  =================-->	
    <footer class="footer">
        <div class="footer-area">
            <div class="container-fluid">
                <div class="container py-5 container_for_maps">
                    <h1 class="text-center">Связаться со мной</h1>
                    <div class="row">
                        <div class="col-md-4">
                            <h3>Мастер Силла Ксения</h3>
                            <h5>Адрес</h5>
                            <p>Москва</p>
                            <h5>Телефон</h5>
                            <a href="tel:89057643096">8-905-764-30-96</a><br>
                            <h5>E-mail</h5>
                            <a href="mailto:natoire@yandex.ru">natoire@yandex.ru</a>
                            <h5>График работы</h5>
                            <p>больше не работает</p>
                        </div>
                        <div class="col-md-2">
                            <h4 class="footer_title text-center">Соц.сети</h4>
                            <div class="text-center pt-3"><a href="https://vk.com/natoire"><i
                                        class="fab fa-vk fa-3x"></i></a></div>
                        </div>
                        <div class="col-md-6 py-1">
                            <div class="yandex_map">
                              <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A454843c9e7682ae09353389ca5ca4be9401503db7f8a193e76918e06390f40f5&amp;width=100%25&amp;height=475&amp;lang=ru_RU&amp;scroll=true"></script>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="container">
                        <div class="row d-flex">
                            <p class="col-lg-12 footer-text text-center">
                                Copyright &copy; Силла Ксения
                                <script>document.write(new Date().getFullYear());</script> Все права защищены
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
	<!--================ End footer Area  =================-->


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
  </body>
</html>