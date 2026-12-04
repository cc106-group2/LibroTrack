      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
          <!--begin::Sidebar Brand-->
          <div class="sidebar-brand">
              <!--begin::Brand Link-->
              <a href="./index.html" class="brand-link">
                  <!--begin::Brand Image-->
                  <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
                  <!--end::Brand Image-->
                  <!--begin::Brand Text-->
                  <span class="brand-text fw-light">LibroTrack</span>
                  <!--end::Brand Text-->
              </a>
              <!--end::Brand Link-->
          </div>
          <!--end::Sidebar Brand-->
          <!--begin::Sidebar Search-->
          <!--end::Sidebar Search-->
          <!--begin::Sidebar Wrapper-->
          <div class="sidebar-wrapper">
              <nav class="mt-2" aria-label="Main navigation">
                  <!--begin::Sidebar Menu-->
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                      id="navigation">

                      <li class="nav-item">
                          <a href="{{ route('home') }}" class="nav-link {{ Request::is('/') ? 'active':'' }}">
                              <i class="nav-icon bi bi-file-earmark"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>
                       <li class="nav-item">
                          <a href={{ route('books')}} class="nav-link">
                              <i class="nav-icon bi bi-file-earmark"></i>
                              <p>Books</p>
                          </a>
                      </li>
                      <li class="nav-item">
                         <a href="{{ route('borrowing') }}" class="nav-link {{ Request::is('borrowing') ? 'active' : '' }}">
                              <i class="nav-icon bi bi-file-earmark"></i>
                              <p>Borrowing</p>
                          </a>
                      </li>
                      <li class="nav-item">
                         <a href="{{ route('overdue') }}" class="nav-link {{ Request::is('overdue') ? 'active' : '' }}">
                              <i class="nav-icon bi bi-file-earmark"></i>
                              <p>Overdue</p>
                          </a>
                      </li> <li class="nav-item">
                         <a href="{{ route('members') }}" class="nav-link {{ Request::is('members') ? 'active' : '' }}">
                              <i class="nav-icon bi bi-file-earmark"></i>
                              <p>Members</p>
                          </a>
                      </li>
                       <li class="nav-item">
                          <a href="{{ route('reports') }}" class="nav-link {{ Request::is('reports') ? 'active' : '' }}">
                              <i class="nav-icon bi bi-file-earmark"></i>
                              <p>Reports</p>
                          </a>
                      </li>
                  </ul>
                  <!--end::Sidebar Menu-->
              </nav>
          </div>
          <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
