<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        {{-- <div class="sidebar-brand">
            <a href="/"> 
                @foreach ($konfigurimet  as $knfigurimi)
                    @if ($knfigurimi->tipi == 'logo_fature')                                                     
                        <img src="{{asset('public/img/konfigurime/'.$knfigurimi->vlera)}}" alt="" style="width: 100px;">
                    @endif
                @endforeach
            </a>
        </div> --}}
        <ul class="sidebar-menu">
            {{-- paneli --}}
            <li class="menu-header">{{ __('perkthime.sidebarpaneli') }}</li>
            {{-- Dashboard --}}
            @if(!auth()->user()->hasRole('superadmin'))
                <li class="{{ (request()->is('/')) ? 'active' : '' }}">
                    <a href="/" class="nav-link">
                        <i data-feather="monitor"></i>
                        <span>{{ __('perkthime.dashboard') }}</span>
                    </a>
                </li>
            @endif
            {{-- Shitje e shpejte --}}
            @canany(['shikokalendareventin'])
                <li class="{{ (request()->is('kalendari/eventet')) ? 'active' : '' }}">
                    <a href="/kalendari/eventet" class="nav-link">
                        <i class='fa fa-calendar-check'></i>
                        <span style="margin-left: 12px;">{{ __('perkthime.kalendarievent') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- banaku hotelit --}}
            @canany(['banakurezervimeve'])
                <li class="{{ (request()->is('banaku/porosirezervimi')) ? 'active' : '' }}">
                    <a href="/banaku/porosirezervimi" class="nav-link">
                        <i class='far fa-money-bill-alt'></i>
                        <span style="margin-left: 12px;">{{ __('perkthime.banakuhotelit') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Shitje e shpejte --}}
            @canany(['shitjeeshpejte'])
                <li class="{{ (request()->is('klientet/shitjeeshpejte')) ? 'active' : '' }}">
                    <a href="/klientet/shitjeeshpejte" class="nav-link">
                        <i class='far fa-money-bill-alt'></i>
                        <span style="margin-left: 12px;">{{ __('perkthime.shitjeeshpejte') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Rezervimet --}}
            @canany(['rezervodhomen', 'listorezervimet', 'listofaturatrezervimit'])
                <li class="dropdown
                    {{ (request()->is('rezervimet/krijorezervime')) ? 'active' : '' }}
                    {{ (request()->is('rezervimet/listorezervimet')) ? 'active' : '' }}
                    {{ (request()->is('faturarezervimi/listofaturat')) ? 'active' : '' }}
                    {{ (request()->is('faturarezervimi/faturateprintuara')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i class='fas fa-hotel'></i>
                        <span style="margin-left: 12px;">{{ __('perkthime.rezervimetsb') }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        @can('rezervodhomen')
                            <li class="{{ (request()->is('rezervimet/krijorezervime')) ? 'active' : '' }}">
                                <a class="nav-link" href="/rezervimet/krijorezervime">
                                    <span>{{ __('perkthime.kalendarirezer') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listorezervimet')
                            <li class="{{ (request()->is('rezervimet/listorezervimet')) ? 'active' : '' }}">
                                <a class="nav-link" href="/rezervimet/listorezervimet">
                                    <span>{{ __('perkthime.listorezervimet') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listofaturatrezervimit')
                            <li class="{{ (request()->is('faturarezervimi/listofaturat')) ? 'active' : '' }}">
                                <a class="nav-link" href="/faturarezervimi/listofaturat">
                                    <span>{{ __('perkthime.listafaturraverezervsb') }}</span>
                                </a>
                            </li>
                        @endcan
                        @if(auth()->user()->fiskal_url)
                            <li class="
                                {{ (request()->is('faturarezervimi/faturateprintuara')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/faturarezervimi/faturateprintuara">
                                    <span>{{ __('perkthime.faturateprintuara') }}</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endcanany
            {{-- Dyqanet --}}
            @canany(['listodyqanet'])
                <li class="{{ (request()->is('magazina/dyqanet')) ? 'active' : '' }}">
                    <a href="/magazina/dyqanet" class="nav-link">
                        <i class="fa fa-store"></i>
                        <span style="margin-left: 12px;">{{ __('perkthime.dyqanetsb') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Dhomat --}}
            @canany(['listdhomat'])
                <li class="{{ (request()->is('hoteli/dhomat')) ? 'active' : '' }}">
                    <a href="/hoteli/dhomat" class="nav-link">
                        <i data-feather="home"></i>
                        <span>{{ __('perkthime.dhomatsidebar') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Administratoret --}}
            @canany(['shtoadmin', 'listoadminet'])
                <li class="dropdown
                    {{ (request()->is('adminet/adminet')) ? 'active' : '' }}
                    {{ (request()->is('adminet/shtoadmin')) ? 'active' : '' }}
                    {{ (request()->is('adminet/perditesoadmin/*')) ? 'active' : '' }}
                    ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="user-plus"></i>
                        <span>{{ __('perkthime.adminetsb') }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        @can('shtoadmin')
                            <li class="
                                {{ (request()->is('adminet/shtoadmin')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/adminet/shtoadmin">
                                    <span>{{ __('perkthime.shtoadmin') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listoadminet')
                            <li class="
                                {{ (request()->is('adminet/adminet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/adminet/adminet">
                                    <span>{{ __('perkthime.listoadmin') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>                        
                </li>
            @endcanany
            {{-- Shitjet. --}}
            @canany(['shtofaturedalese', 'listofaturatdalese', 'listotransaksionetdalese'])
                <li class="dropdown
                    {{ (request()->is('klientet/krijofature/*')) ? 'active' : '' }}
                    {{ (request()->is('klientet/krijofature')) ? 'active' : '' }}
                    {{ (request()->is('klientet/faturat')) ? 'active' : '' }}
                    {{ (request()->is('klientet/shikofaturen/*')) ? 'active' : '' }}
                    {{ (request()->is('klientet/listotransaksionetdalese/*')) ? 'active' : '' }}
                    {{ (request()->is('klientet/faturateprintuara')) ? 'active' : '' }}
                    {{ (request()->is('klientet/listotransaksionetdalese')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="dollar-sign"></i>
                        <span>{{ __('perkthime.shitjet') }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        @can('shtofaturedalese')
                            <li class="
                                {{ (request()->is('klientet/krijofature')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/klientet/krijofature">
                                    <span>{{ __('perkthime.shtofaturehyrese') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listofaturatdalese')
                            <li class="
                                {{ (request()->is('klientet/faturat')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/klientet/faturat">
                                    <span>{{ __('perkthime.listofaturat') }}</span>
                                </a>
                            </li>
                        @endcan
                        @if(auth()->user()->fiskal_url)
                            <li class="
                                {{ (request()->is('klientet/faturateprintuara')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/klientet/faturateprintuara">
                                    <span>{{ __('perkthime.faturateprintuara') }}</span>
                                </a>
                            </li>
                        @endif
                        @can('listotransaksionetdalese')
                            <li class="
                                {{ (request()->is('klientet/listotransaksionetdalese')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/klientet/listotransaksionetdalese">
                                    <span>{{ __('perkthime.listotransaksionet') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany
            {{-- Furnizimet. --}}
            @canany(['shtofaturehyrese', 'listofaturathyrese', 'listotransaksionethyrese'])
                <li class="dropdown
                    {{ (request()->is('furnitoret/krijofature/*')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/krijofature')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/faturat')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/shikofaturen/*')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/listotransaksionethyrese/*')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/listotransaksionethyrese')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="shopping-cart"></i>
                        <span>{{ __('perkthime.furnizimet') }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        @can('shtofaturehyrese')
                            <li class="
                                {{ (request()->is('furnitoret/krijofature')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/furnitoret/krijofature">
                                    <span>{{ __('perkthime.shtofaturedalese') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listofaturathyrese')
                            <li class="
                                {{ (request()->is('furnitoret/faturat')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/furnitoret/faturat">
                                    <span>{{ __('perkthime.listofaturat') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listotransaksionethyrese')
                            <li class="
                                {{ (request()->is('furnitoret/listotransaksionethyrese')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/furnitoret/listotransaksionethyrese">
                                    <span>{{ __('perkthime.listotransaksionet') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany
            {{-- Punonjesit --}}
            @canany(['shtopunetor', 'listopunetoret'])
                <li class="dropdown
                    {{ (request()->is('punonjesit/punonjesit')) ? 'active' : '' }} 
                    {{ (request()->is('punonjesit/listopunonjesit')) ? 'active' : '' }}
                    {{ (request()->is('punonjesit/shikoprofilin/*')) ? 'active' : '' }}
                    {{ (request()->is('punonjesit/merrviewperditesimp/*')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="user-plus"></i>
                        <span>{{ __('perkthime.punonjesit') }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        @can('shtopunetor')
                            <li class="
                                {{ (request()->is('punonjesit/punonjesit')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/punonjesit/punonjesit">
                                    <span>{{ __('perkthime.shtopunonjes') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listopunetoret')
                            <li class="
                                {{ (request()->is('punonjesit/listopunonjesit')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/punonjesit/listopunonjesit">
                                    <span>{{ __('perkthime.listopunonjesit') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>                        
                </li>
            @endcanany
            {{-- Furnitoret --}}
            @canany(['listofurnitor'])
                <li class="dropdown
                    {{ (request()->is('furnitoret/listofurnitoret')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/profilifurnitor/*')) ? 'active' : '' }}
                    {{ (request()->is('furnitoret/krijofature/*')) ? 'active' : '' }}
                ">
                    <a href="/furnitoret/listofurnitoret" class="nav-link">
                        <i data-feather="users"></i>
                        <span>{{ __('perkthime.furnitoret') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Klientet --}}
            @canany(['listoklientet'])
                <li class="
                    {{ (request()->is('klientet/listoklientet')) ? 'active' : '' }}
                    {{ (request()->is('klientet/profiliklient/*')) ? 'active' : '' }}
                    {{ (request()->is('klientet/krijofature/*')) ? 'active' : '' }}
                ">
                    <a href="/klientet/listoklientet" class="nav-link">
                        <i data-feather="users"></i>
                        <span>{{ __('perkthime.klientet') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Magazina --}}
            @canany(['lexogjendjemagazine', 'listoartikujt', 'listorecetat'])
                <li class="dropdown
                    {{ (request()->is('magazina/gjendjemagazine')) ? 'active' : '' }}
                    {{ (request()->is('magazina/artikujt')) ? 'active' : '' }}
                    {{ (request()->is('magazina/recetat')) ? 'active' : '' }}
                    {{ (request()->is('magazina/rishikomagazinen')) ? 'active' : '' }}
                    {{ (request()->is('magazina/shtohyrjedalje')) ? 'active' : '' }}
                    {{ (request()->is('magazina/transferomagazinen')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="git-pull-request"></i>
                        <span>{{ __('perkthime.magazina') }}</span>
                    </a>   
                    <ul class="dropdown-menu">
                        @can('lexogjendjemagazine')
                            <li class="
                                {{ (request()->is('magazina/gjendjemagazine')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/magazina/gjendjemagazine">
                                    <span>{{ __('perkthime.gjendjemagazine') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listoartikujt')
                            <li class="
                                {{ (request()->is('magazina/artikujt')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/magazina/artikujt">
                                    <span>{{ __('perkthime.artikujt') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listorecetat')
                            <li class="
                                {{ (request()->is('magazina/recetat')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/magazina/recetat">
                                    <span>{{ __('perkthime.recetatsidebar') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>                        
                </li>
            @endcanany
            {{-- Raportet --}}
            @canany(['grafikefurnitor', 'grafikeklient', 'arketimshpenzime', 'grafikeartikull'])
                <li class="dropdown
                    {{ (request()->is('raportet/grafikefurnitor')) ? 'active' : '' }}
                    {{ (request()->is('raportet/grafikeklient')) ? 'active' : '' }} 
                    {{ (request()->is('raportet/arketimshpenzime')) ? 'active' : '' }}
                    {{ (request()->is('raportet/raportartikujsh')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="bar-chart"></i>
                        <span>{{ __('perkthime.raportet') }}</span>
                    </a>   
                    <ul class="dropdown-menu">
                        @can('grafikefurnitor')
                            <li class="
                                {{ (request()->is('raportet/grafikefurnitor')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/raportet/grafikefurnitor">
                                    <span>{{ __('perkthime.mefurnitor') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('grafikeklient')
                            <li class="
                                {{ (request()->is('raportet/grafikeklient')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/raportet/grafikeklient">
                                    <span>{{ __('perkthime.meklient') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('grafikeartikull')
                            <li class="
                                {{ (request()->is('raportet/raportartikujsh')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/raportet/raportartikujsh">
                                    <span>{{ __('perkthime.meartikull') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('arketimshpenzime')
                            <li class="
                                {{ (request()->is('raportet/arketimshpenzime')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/raportet/arketimshpenzime">
                                    <span>{{ __('perkthime.arketimshpenzime') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>                        
                </li>
            @endcanany
            {{-- Shpenzimet --}}
            @canany(['listoshpenzimet'])
                <li class="dropdown
                    {{ (request()->is('shpenzimet/shpenzimet')) ? 'active' : '' }}
                ">
                    <a href="/shpenzimet/shpenzimet" class="nav-link">
                        <i data-feather="users"></i>
                        <span>{{ __('perkthime.shpenzimetsb') }}</span>
                    </a>
                </li>
            @endcanany
            {{-- Parametrat --}}
            @canany(['listorolet', 'shikoprivilegjet', 'listoshtetet', 'listoqytetet', 'listomonedhat', 'listkatet', 'listkatdhomave', 'listovaktetrezervimit', 'listokatshpenzime', 'listomenyrepagese', 'listokategoriartikulli', 'listonjesimateseartikulli', 'listollogaribankare', 'listotvsh', 'listokonfigurime'])
                <li class="dropdown
                    {{ (request()->is('parametra/rolet')) ? 'active' : '' }}
                    {{ (request()->is('parametra/privilegjet')) ? 'active' : '' }}
                    {{ (request()->is('parametra/shtetet')) ? 'active' : '' }}
                    {{ (request()->is('parametra/qytetet')) ? 'active' : '' }}
                    {{ (request()->is('parametra/monedhat')) ? 'active' : '' }}
                    {{ (request()->is('parametra/katet')) ? 'active' : '' }}
                    {{ (request()->is('parametra/vakterezervimi')) ? 'active' : '' }}
                    {{ (request()->is('parametra/burimerezervimi')) ? 'active' : '' }}
                    {{ (request()->is('parametra/katdhomave')) ? 'active' : '' }}
                    {{ (request()->is('parametra/katshpenzime')) ? 'active' : '' }}
                    {{ (request()->is('parametra/menyrapageses')) ? 'active' : '' }}
                    {{ (request()->is('parametra/kategoriartikulli')) ? 'active' : '' }}
                    {{ (request()->is('parametra/njesimateseartikulli')) ? 'active' : '' }}
                    {{ (request()->is('parametra/tvsh')) ? 'active' : '' }}
                    {{ (request()->is('parametra/llogaribankare')) ? 'active' : '' }}
                    {{ (request()->is('parametra/konfigurimet')) ? 'active' : '' }}
                ">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="settings"></i>
                        <span>{{ __('perkthime.parametrat') }}</span>
                    </a>   
                    <ul class="dropdown-menu">
                        @can('krijorolet')
                            <li class="
                                {{ (request()->is('parametra/rolet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/rolet">
                                    <span>{{ __('perkthime.roletsb') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('shikoprivilegjet')
                            <li class="
                                {{ (request()->is('parametra/privilegjet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/privilegjet">
                                    <span>{{ __('perkthime.privilegjetsb') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listoshtetet')
                            <li class="
                                {{ (request()->is('parametra/shtetet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/shtetet">
                                    <span>{{ __('perkthime.shtetet') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listoqytetet')
                            <li class="
                                {{ (request()->is('parametra/qytetet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/qytetet">
                                    <span>{{ __('perkthime.qytetet') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listomonedhat')
                            <li class="
                                {{ (request()->is('parametra/monedhat')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/monedhat">
                                    <span>{{ __('perkthime.monedhat') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listkatet')
                            <li class="
                                {{ (request()->is('parametra/katet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/katet">
                                    <span>{{ __('perkthime.katetsidebar') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listkatdhomave')
                            <li class="
                                {{ (request()->is('parametra/katdhomave')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/katdhomave">
                                    <span>{{ __('perkthime.katdhomave') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listovaktetrezervimit')
                            <li class="
                                {{ (request()->is('parametra/vakterezervimi')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/vakterezervimi">
                                    <span>{{ __('perkthime.vakterezervimi') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listoburimerezervimi')
                            <li class="
                                {{ (request()->is('parametra/burimerezervimi')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/burimerezervimi">
                                    <span>{{ __('perkthime.burimerezervimi') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listokatshpenzime')
                            <li class="
                                {{ (request()->is('parametra/katshpenzime')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/katshpenzime">
                                    <span>{{ __('perkthime.kategorshpenz') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listomenyrepagese')
                            <li class="
                                {{ (request()->is('parametra/menyrapageses')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/menyrapageses">
                                    <span>{{ __('perkthime.tippagese') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listokategoriartikulli')
                            <li class="
                                {{ (request()->is('parametra/kategoriartikulli')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/kategoriartikulli">
                                    <span>{{ __('perkthime.kategoriteartikulli') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listonjesimateseartikulli')
                            <li class="
                                {{ (request()->is('parametra/njesimateseartikulli')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/njesimateseartikulli">
                                    <span>{{ __('perkthime.njesimateseartikulli') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listotvsh')
                            <li class="
                                {{ (request()->is('parametra/tvsh')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/tvsh">
                                    <span>{{ __('perkthime.tvsh') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listokonfigurime')
                            <li class="
                                {{ (request()->is('parametra/konfigurimet')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/konfigurimet">
                                    <span>{{ __('perkthime.kunfigurimet') }}</span>
                                </a>
                            </li>
                        @endcan
                        @can('listollogaribankare')
                            <li class="
                                {{ (request()->is('parametra/llogaribankare')) ? 'active' : '' }}
                            ">
                                <a class="nav-link" href="/parametra/llogaribankare">
                                    <span>{{ __('perkthime.lgrbankaresb') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>                        
                </li>
            @endcanany
        </ul>
    </aside>
</div>