{extends file="layouts/main.tpl"}

{block name="title"}Categories list - Blog{/block}

{block name="content"}
  <h1>Categories list</h1>
    {foreach $data as $item}
      <section class="category-block">
        <h2>{$item.category->getName()}</h2>

          {if $item.category->getDescription()}
            <div class="description">
                {$item.category->getDescription()}
            </div>
          {/if}

        <ul class="list">
            {foreach $item.posts as $post}
              <li>
                <a href="/post/{$post->getId()}">{$post->getTitle()}</a>
              </li>
            {/foreach}
        </ul>

        <a class="more-link" href="/category/{$item.category->getId()}">
          All posts →
        </a>
      </section>
    {/foreach}
{/block}
