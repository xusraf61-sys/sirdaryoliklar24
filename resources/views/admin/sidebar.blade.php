<div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="http://127.0.0.1:8000/"> <span
                class="logo-name">Sirdaryoliklar</span>
            </a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li class="dropdown active">
              <a href="{{ route('admin.dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            <li class="dropdown">
              <a href="{{  route('admin.categories.index')  }}" class=" nav-link"><i
                  data-feather="briefcase"></i><span>Categories</span></a>

            </li>

            <li class="dropdown">
                <a href="{{  route('admin.post.index')  }}" class=" nav-link"><i
                    data-feather="file-text"></i><span>Posts</span></a>

              </li>
              <li class="dropdown">
                  <a href="{{ route('admin.tags.index') }}" class="nav-link">
                      <i data-feather="tag"></i><span>Tags</span>
                  </a>
              </li>

              <li class="dropdown">
                <a href="{{ route('admin.ads.index') }}" class="nav-link">
                    <i data-feather="tag"></i><span>Ads</span>
                </a>
            </li>

          </ul>
        </aside>
      </div>
