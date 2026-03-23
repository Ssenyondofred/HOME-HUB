<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar position-relative">
		
	  	<div class="multinav">
		  <div class="multinav-scroll" style="height: 100%;">	
			  <!-- sidebar menu-->
			  <ul class="sidebar-menu" data-widget="tree">			
				<li class="treeview">
				  <a href="#">
					<i data-feather="users"></i>
					<span>Users Accounts</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="{{ route('users.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Register account</a></li>
					<li><a href="{{ route('users.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage accounts</a></li>
				  </ul>
				</li>
				<li class="treeview">
				  <a href="#">
					<i data-feather="monitor"></i>
					<span>User Roles</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="{{ route('roles.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Create role</a></li>
					<li><a href="{{ route('roles.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage roles</a></li>
				  </ul>
				</li>				
	 
				<li class="treeview">
				  <a href="#">
					<i data-feather="settings"></i>
					<span>Settings</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Titles</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Districts</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Ambulance Classes</a></li>
				  </ul>
				</li>
			  </ul>
			  
		  </div>
		</div>
    </section>
  </aside>