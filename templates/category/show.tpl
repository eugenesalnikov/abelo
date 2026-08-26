{extends file="layouts/main.tpl"}

{block name="title"}{$category->getName()} - Blog{/block}

{block name="content"}
    <h1>{$category->getName()}</h1>
    <div class="category-description">
        {$category->getDescription()}
    </div>
    <div class="posts">
        {foreach $posts as $post}
            <div class="post">
                <h2><a href="/post/{$post->getId()}">{$post->getTitle()}</a></h2>
                <div class="post-published-at">
                    Published at: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
                </div>
                <div class="post-views">
                    Views: {$post->getViews()}
                </div>
            </div>
        {/foreach}
    </div>

    <form method="get" id="sort-form">
        <label for="sort">Sort by:</label>
        <select name="sort" id="sort" onchange="this.form.submit()">
            <option value="date" {if $sort == 'date'}selected{/if}>Publish date</option>
            <option value="views" {if $sort == 'views'}selected{/if}>Views</option>
        </select>

        {if $currentPage > 1}
            <input type="hidden" name="page" value="1">
        {/if}
    </form>

    {if $totalPages > 1}


        <div class="pagination">
            {for $i=1 to $totalPages}
                <a href="?sort={$sort}&page={$i}" {if $i == $currentPage}style="font-weight: bold" {/if}>
                    {$i}
                </a>
            {/for}
        </div>
    {/if}
{/block}
