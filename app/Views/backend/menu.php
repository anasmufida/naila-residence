<div class="sidebar-wrapper active bg-primary">
<div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo" style="margin-left: 18px;">
                            <a href="index.html" class="text-white">Naila Residence</a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">

                        <li class="sidebar-item  <?= $menu_active == 'dashboard' ? 'active' : ''; ?>">
                            <a href="<?= base_url('admin') ?>" class="sidebar-link">
                                <i class="text-white bi bi-speedometer2"></i>
                                <span class="text-white">Dashboard</span>
                            </a>
                        </li>


                    

                        <li class="sidebar-title text-white">Edit Menu</li>
                        
                        <li class="sidebar-item <?= $menu_active == 'home' ? 'active' : ''; ?>  has-sub ">
                            <a href="#" class="sidebar-link">
                                <i class="text-white bi bi-house-door-fill"></i>
                                <span class="text-white">Home</span>
                            </a>
                            <ul class="submenu <?= $menu_active == 'home' ? 'active' : ''; ?> submenu-open" style="--submenu-height: 172px;">     
                                <li class="submenu-item <?= $menu_active == 'home' ? 'active' : ''; ?>">
                                    <a href="<?= base_url('admin/home/slider') ?>" class="submenu-link">Slider Image</a>
                                </li>     
                                <li class="submenu-item <?= $menu_active == 'galeri_home' ? 'active' : ''; ?>">
                                    <a href="<?= base_url('admin/home/galeri') ?>" class=" submenu-link">Galeri</a>
                                </li>  
                                <li class="submenu-item <?= $menu_active == 'tentang_kami' ? 'active' : ''; ?>">
                                    <a href="<?= base_url('admin/home/tentang') ?>" class="submenu-link">Tentang Kami</a>  
                                </li>
                            </ul>
                        </li> 

                        <li class="sidebar-item  has-sub">
                            <a href="#" class="sidebar-link">
                                <i class="text-white bi bi-cash"></i>
                                <span class="text-white">Price</span>
                            </a>
                            
                            <ul class="submenu submenu-closed" style="--submenu-height: 344px;">   
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link text-white">Price Image</a>
                                </li>    
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link text-white">Price Card 1</a>
                                </li>
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link text-white">Price Card 2</a>  
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item <?= $menu_active == 'contact' ? 'active' : ''; ?>">
                            <a href="<?= base_url('admin/contact') ?>" class='sidebar-link'>
                                <i class="text-white bi bi-person-lines-fill"></i>
                                <span class="text-white">Contact Us</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item <?= $menu_active == 'cta' ? 'active' : ''; ?>">
                            <a href="<?= base_url('admin/cta') ?>" class='sidebar-link'>
                                <i class="text-white bi bi-telephone-outbound-fill"></i>
                                <span class="text-white">Call To Action</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item <?= $menu_active == 'footer' ? 'active' : ''; ?>">
                            <a href="<?= base_url('admin/footer') ?>" class='sidebar-link'>
                                <i class="text-white fas fa-shoe-prints"></i>
                                <span class="text-white">Footer</span>
                            </a>
                        </li>
                         
                        <li class="sidebar-title text-white">profile</li>

                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-white bi bi-person-badge"></i>
                                <span class="text-white">Profile</span>
                                <span class="badge bg-danger" style="margin-left:83px;">soon</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-white bi bi-eye-slash-fill"></i>
                                <span class="text-white">Ubah Password</span>
                                <span class="badge bg-danger" style="margin-left:60px;">soon</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item">
                            <a href="<?= base_url('logout-admin') ?>" class='sidebar-link'>
                                <i class="text-danger bi bi-power"></i>
                                <span class="text-danger">Logout</span>
                            </a>
                        </li>                         
 
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
       