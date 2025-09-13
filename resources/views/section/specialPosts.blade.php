
                        
 
<section class="posts">
    <div class="container">
        <ul class="posts__list basic-flex">
            @foreach($specialPosts as $post)
                <li class="posts__item">
                    <a href=" route('postDetail',$post->slug)">
                        <img src="img/top1.png" alt="Image" class="posts__img">
                        <h2 class="posts__title">{{ $post->title_uz }}</h2>
                        <span class="posts__date">{{ $post->created_at->format('H:i') }} / {{ $post->created_at->format('d.m.y') }}</span>
                    </a>
                </li>
            @endforeach
          </ul>
    </div>
</section>
