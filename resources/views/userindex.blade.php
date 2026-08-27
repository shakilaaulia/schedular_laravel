<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedular |  @yield('title')</title>
    <link href="{{ asset('icon') }}/logo.png" rel='shortcut icon'>

    <!-- Bootstrap CSS and JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/sidebar.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/card.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- JavaScript -->
    <script type="text/javascript" src="{{ asset('assets') }}/js/bootstrap.bundle.min.js"></script> 
    
     <!-- Fonts -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/style.css">
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">

     <!-- JS Cadangan -->
       <!-- 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script type="text/javascript" src="{{ asset('assets') }}/js/jquery-3.2.1.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets') }}/js/bootstrap.bundle.js"></script> 
    <script type="text/javascript" src="{{ asset('assets') }}/js/bootstrap.js"></script> 
    <script type="text/javascript" src="{{ asset('assets') }}/js/script.js"></script>  -->

</head>
<body>
    <!--Main Navigation-->
<header>
  <!-- Sidebar -->
  <nav id="sidebarMenu" class="collapse d-lg-block sidebar collapse bg-white">
    <div class="position-sticky">
      <div class="list-group list-group-flush mx-3 mt-3">

    
        <a href="/user/home" class="list-group-item list-group-item-action py-2 ripple active" aria-current="true">
          <img class="icon" src="{{ asset('icon') }}/homecoklat.svg" width="18" height="18">
          <span>Dashboard</span>
        </a>
       
       
        <a href="/user/profil" class="list-group-item list-group-item-action py-2 ripple">
          <img class="icon" src="{{ asset('icon') }}/orgcoklat.svg" width="18" height="18">
          <span>Profil</span>
        </a>
       
        <a href="/user/jadwal" class="list-group-item list-group-item-action py-2 ripple">
          <img class="icon" src="{{ asset('icon') }}/jadwalcoklat.svg" width="18" height="18">
          <span>Jadwal Mengajar</span>
        </a>
      
        
        <a href="/user/agenda" class="list-group-item list-group-item-action py-2 ripple">
           <img class="icon" src="{{ asset('icon') }}/agendacoklat.svg" width="18" height="18">
           <span>Agenda Mengajar</span>
        </a>

        <a href="/user/laporan" class="list-group-item list-group-item-action py-2 ripple">
          <i class="bi bi-database-fill"></i>
          <span>Laporan Agenda</span>
        </a>
       
        <a href="{{ route('logout') }}" onClick="return confirmLogout()" class="list-group-item list-group-item-action py-2 ripple" >
         <img class="icon" src="{{ asset('icon') }}/logoutcoklat.svg" width="18" height="18">
         <span>Log Out</span>
        </a>
      
      </div>
    </div>
  </nav>
  <!-- Sidebar -->

  <!-- Navbar -->
  <nav
       id="main-navbar"
       class="navbar navbar-expand-lg navbar-light fixed-top"
      style="background-color:#2C98F0;">
    <!-- Container wrapper -->
    <div class="container-fluid">
      <!-- Toggle button -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
        aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list"></i></i>
      </button>

         <!-- Brand -->
          <a class="navbar-brand" href="#"  style="color:#FFFFFF;">
            <img src="{{ asset('icon') }}/logo.svg" width="45" height="45" class="img-fluid" alt="Sample image">
          Schedular
          </a>
          
      <!-- Search form -->

      <form class="d-none d-md-flex input-group w-auto my-auto">
        <input autocomplete="off" type="search" class="form-control rounded" placeholder='Cari' style="min-width: 225px"/>
        <button type="button" class="btn btn-primary" style="background-color : #038DFE; border : 1px;">
          <i class="bi bi-search"></i>
        </button>
      </form>

    </div>
    <!-- Container wrapper -->
  </nav>
  <!-- Navbar -->  
</header>
<!--Main Navigation-->

<!--Main layout-->
  @include('konten') 
<!--Main layout-->


    <!-- Custom scripts -->
    <script>
  const activePage = window.location.pathname;
const navLinks = document.querySelectorAll('nav a').forEach(link => {
  if(link.href.includes(`${activePage}`)){
    link.classList.add('active');
    console.log(link);
  }
  else{
    link.classList.remove('active');
    console.log(link);
  }
})
  
  function confirmLogout()
{
var agree=confirm("Apakah anda yakin akan logout?");
if (agree)
return true ;
else
return false ;
}

 // JavaScript function to redirect
        function redirectToAgendaForm() {
            window.location.href = "{{ route('showuser') }}";
        }

        $(document).ready(function () {
            $('#agendaModal').modal('show');
        });
</script>
    
</body>
</html>

