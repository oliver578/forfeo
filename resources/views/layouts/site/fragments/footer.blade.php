      @php
      $parameter = \App\Models\Parameter::first();
      $cats = \App\Models\Category::all()
      @endphp
      <!-- Footer Section Start -->
      <footer class="footer-wrap px-20">
          <div class="footer-top container">
                  <div class="row ptb-60">
                      <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                          <div class="footer-widget">
                              <a href="index.html" class="footer-logo">
                                  <img width="400" src="{{bucket($parameter->footer_logo)}}" alt="Image">
                              </a>
                              <p class="comp-desc">
                                  Lorem ipsum dolor sit amet consc tetur adicing elit. Dolor emque dicta molest enim beatae ame consequ atur tempo pretium auctor nam.
                              </p>
                              <div class="newsletter-form contact-form">
                                  <form class="" action="{{route('newsletters.save')}}" method="post">
                                      @csrf
                                      <div class="col-12">
                                          <input type="email" name="email" placeholder="Email Address" required>
                                      </div>

                                      <div class="col-12">
                                          <button type="submit">S'inscrire</button>
                                      </div>

                                      <!-- Start Form Message -->
                                      <div class="col-12">
                                          <div class="msg_submit text-center alert alert-success successform subscribe__msg" role="alert">
                                              Your subscribe was sent successfully.
                                          </div>
                                      </div>
                                      <!-- End Form Message -->

                                  </form>
                              </div>
                          </div>
                      </div>
                      <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6">
                          <div class="footer-widget">
                              <h3 class="footer-widget-title">{{ dtrans('messages.categories.list') }}</h3>
                              <ul class="footer-menu list-style">
                                  @foreach($cats as $cat)
                                  <li>
                                      <a href="{{route('categories.show', $cat->id)}}">
                                          {{$cat->name}}
                                      </a>
                                  </li>
                                  @endforeach
                              </ul>
                          </div>
                      </div>
                      <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6">
                          <div class="footer-widget">
                              <h3 class="footer-widget-title">Pages</h3>
                              <ul class="footer-menu list-style">
                                  <li>
                                      <a href="{{route('home')}}">
                                          {{ dtrans('messages.home') }}
                                      </a>
                                  </li>
                                  <li>
                                      <a href="{{route('howitsworks')}}">
                                          {{ dtrans('messages.how_its_works') }}
                                      </a>
                                  </li>
                                  <li>
                                      <a href="{{route('forcompanies')}}">
                                          {{ dtrans('messages.for_companies') }}
                                      </a>
                                  </li>
                                  <li>
                                      <a href="{{route('contact')}}">
                                          {{ dtrans('messages.contacts.title') }}
                                      </a>
                                  </li>
                                  <li>
                                      <a href="{{route('about')}}">
                                          {{ dtrans('messages.about') }}
                                      </a>
                                  </li>
                                  <li>
                                      <a href="{{route('terms')}}">
                                          {{ dtrans('messages.terms') }}
                                      </a>
                                  </li>
                                  <li>
                                      <a href="{{route('privacy')}}">
                                          {{ dtrans('messages.privacy') }}
                                      </a>
                                  </li>
                              </ul>
                          </div>
                      </div>
                      <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                          <div class="footer-widget">
                              <h3 class="footer-widget-title">Contact Info</h3>
                              <ul class="contact-info list-style">
                                  <li>
                                      <i class="bx bx-location-plus"></i>
                                      <h6>Adresse</h6>
                                      <p>{{$parameter->contact_address}}</p>
                                  </li>
                                  <li>
                                      <i class="bx bx-envelope"></i>
                                      <h6>Email</h6>
                                      <a href="mailto:{{$parameter->contact_email}}">{{$parameter->contact_email}}</a>
                                  </li>
                                  <li>
                                      <i class="bx bx-phone-call"></i>
                                      <h6>Téléphone</h6>
                                      <a href="tel:{{$parameter->contact_phone}}">{{$parameter->contact_phone}}</a>
                                  </li>
                              </ul>
                          </div>
                      </div>
                  </div>
          </div>
          <div class="footer-bottom">
              <div class="container">
                  <div class="row align-items-center">
                      <div class="col-lg-8 col-md-6 col-sm-7">
                          <p class="copyright-text">© {{date('Y')}} FORFEO - Tous droits reservés.</p>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-5">
                          <ul class="social-profile style1 list-style">
                              <li>
                                  <a href="{{$parameter->facebook_social}}">
                                      <i class="ri-facebook-fill"></i>
                                  </a>
                              </li>
                              <li>
                                  <a href="{{$parameter->x_social}}">
                                      <i class="ri-twitter-fill"></i>
                                  </a>
                              </li>
                              <li>
                                  <a href="{{$parameter->instagram_social}}">
                                      <i class="ri-instagram-line"></i>
                                  </a>
                              </li>
                              <li>
                                  <a href="{{$parameter->linkedin_social}}">
                                      <i class="ri-linkedin-fill"></i>
                                  </a>
                              </li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
      </footer>
      <!-- Footer Section End -->