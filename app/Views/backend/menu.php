<div class="sidebar-wrapper active">
<div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo" style="margin-left: 28px;color:#45b39d;">
                            <a href="index.html">E-ABSENSI</a>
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
                                <i class="text-primary bi bi-speedometer2"></i>
                                <span class="text-primary">Dashboard</span>
                            </a>
                        </li>
                    

                        <li class="sidebar-title text-primary">Edit Menu</li>
                        
                        <li class="sidebar-item  has-sub">
                            <a href="#" class="sidebar-link">
                                <i class="text-primary bi bi-house-door-fill"></i>
                                <span>Home</span>
                            </a>
                            
                            <ul class="submenu submenu-closed" style="--submenu-height: 344px;">   
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link">Slider Image</a>
                                </li>    
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link">Galeri</a>
                                </li>
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link">Tentang Kami</a>  
                                </li>
                            </ul>
                        </li>                        
                        <li class="sidebar-item  has-sub">
                            <a href="#" class="sidebar-link">
                                <i class="text-primary bi bi-cash"></i>
                                <span>Price</span>
                            </a>
                            
                            <ul class="submenu submenu-closed" style="--submenu-height: 344px;">   
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link">Price Image</a>
                                </li>    
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link">Price Card 1</a>
                                </li>
                                <li class="submenu-item  ">
                                    <a href="#" class="submenu-link">Price Card 2</a>  
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-primary bi bi-person-lines-fill"></i>
                                <span class="text-primary">Contact Us</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-primary bi bi-telephone-outbound-fill"></i>
                                <span class="text-primary">Call To Action</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-primary fas fa-shoe-prints"></i>
                                <span class="text-primary">Footer</span>
                            </a>
                        </li>
                         
                        <li class="sidebar-title text-primary">profile</li>

                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-primary bi bi-person-badge"></i>
                                <span class="text-primary">Profile</span>
                                <span class="badge bg-danger" style="margin-left:83px;">soon</span>
                            </a>
                        </li>                        
                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link'>
                                <i class="text-primary bi bi-eye-slash-fill"></i>
                                <span class="text-primary">Ubah Password</span>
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
       