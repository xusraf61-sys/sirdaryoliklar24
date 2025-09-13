<div class="column-news">
    <h2 class="news__title">Последние новости</h2>
    <ul class="news__list basic-flex">
        @foreach ($lastesPosts as $post )
        <li class="news__item">
            <a href="#" class="basic-flex news__link">
                <div class="news-image-wrapper">
                    <img src="img/top1.png" alt="Image" class="posts__img">
                </div>
                <div class="news-box basic-flex">
                    <h4 class="news__title">{{ $post['title_'.\App::getLocale()] }}</h4>
                    <p class="news__description">
                        {!! Str::limit($post->{'body_'.\App::getLocale()}, 100) !!}
                    </p>
                    <span class="news__date basic-flex">
                        {{ $post->created_at->format('H:i')}} / {{ $post->created_at->format('d.m.Y') }}
                    </span>
                </div>
            </a>
        </li>
        @endforeach
    </ul>
    <button type="button" class="btn load-more-btn">Больше новостей</button>
</div>
