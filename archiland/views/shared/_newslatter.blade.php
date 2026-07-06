<section id="view-all-projects" class="call-to-action text-light bg-color padding40" aria-label="cta"
         style="background-size: cover;">
    <div class="container" style="background-size: cover;">
        <div class="row align-items-center" style="background-size: cover;">

            <div class="col-md-6 text-right" style="background-size: cover;">
                <div class="d-flex">
                    <input type="text" name="email" id="subscribe_email" style="height: 60px;border: solid 1px white;"
                           class="form-control no-bg text-left"
                           placeholder="{{trans("home.email")}}">
                    <a id="btn-subscibe" href="/" data-lang="{{app()->getLocale()}}" class="btn btn-line black btn-big"
                       style="width:271px;padding-top: 19px;margin-left: 4px">{{trans("home.subscribe")}}</a>
                </div>
            </div>
            <div class="col-md-6" style="background-size: cover;">
                <h3 class="font-size-20 no-margin">{{trans("home.newslatter_title")}} </h3>
            </div>


        </div>
    </div>
</section>
