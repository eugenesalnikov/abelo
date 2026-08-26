{extends file="layouts/main.tpl"}

{block name="title"}{$category->getName()} - Блог{/block}

{block name="content"}
  <h1>{$category->getName()}</h1>
    {if $category->getDescription()}
      <div class="description">
          {$category->getDescription()}
      </div>
    {/if}
  <form method="get" class="sort">
    <label for="sort">Сортировка по:</label>
    <select name="sort" id="sort" onchange="this.form.submit()">
      <option value="date" {if $sort == 'date'}selected{/if}>Дате публикации</option>
      <option value="views" {if $sort == 'views'}selected{/if}>Кол-ву просмотров</option>
    </select>
  </form>
    {foreach $posts as $post}
      <div class="card">
        <h3>
          <a href="/post/{$post->getId()}">{$post->getTitle()}</a>
        </h3>
        <div class="meta">
          Дата публикации: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
        </div>
        <div class="meta">
          Views: {$post->getViews()}
        </div>
      </div>
    {/foreach}

    {if $totalPages > 1}
      <div class="pagination">
          {for $i=1 to $totalPages}
            <a href="?sort={$sort}&page={$i}"
               class="{if $i == $currentPage}active{/if}">
                {$i}
            </a>
          {/for}
      </div>
    {/if}
{/block}
