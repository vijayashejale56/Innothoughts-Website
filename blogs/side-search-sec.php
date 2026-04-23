<div class="col-lg-4">
  <div class="sidebar">
    <!-- Search Box -->
    <div class="search-box">
      <input type="text" placeholder="Search posts..." id="search-input">
    </div>

    <!-- Latest Posts Widget -->
    <div class="widget last-post-thum">
      <h6 class="title-widget">Latest Posts</h6>
      <div id="latest-posts"></div>
    </div>
  </div>
</div>

<script>
(async function() {
  const res = await fetch('./posts.json'); // Make sure path is correct
  const posts = await res.json();

  const latestPostsContainer = document.getElementById('latest-posts');
  const searchInput = document.getElementById('search-input');

  // Remove duplicates by slug
  const uniquePosts = Array.from(new Map(posts.map(p => [p.slug, p])).values());

  // Sort newest first
  uniquePosts.sort((a, b) => new Date(b.date) - new Date(a.date));

  // Render posts
  function render(postsToRender) {
    latestPostsContainer.innerHTML = '';
    postsToRender.forEach(post => {
      const date = new Date(post.date);
      const day = date.getDate();
      const month = date.toLocaleString('default', {
        month: 'short'
      });

      const div = document.createElement('div');
      div.className = 'item d-flex align-items-center';
      div.innerHTML = `
        <div>
        <!--
          <div class="img">
            <a href="/posts/${post.slug}.php">
              <img src="${post.image}" alt="${post.title}">
              <span class="date"><span>${day} / <br>${month}</span></span>
            </a>
          </div>
          -->
        </div>
        <div class="cont">
          <h6><a href="https://www.innothoughts.com/blogs/${post.slug}.php">${post.title}</a></h6>
        </div>
      `;
      latestPostsContainer.appendChild(div);
    });
  }

  // Initial render
  render(uniquePosts);

  // Live search by multiple words (title or tags)
  searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase().trim();
    const queryWords = query.split(/\s+/); // split by spaces

    const filtered = uniquePosts.filter(post => {
      const title = post.title.toLowerCase();
      const tags = post.tags.map(tag => tag.toLowerCase());
      // All query words must exist in title OR tags
      return queryWords.every(word =>
        title.includes(word) || tags.some(t => t.includes(word))
      );
    });

    render(filtered);
  });
})();
</script>