const dateEl=document.getElementById('tanggal'), timeEl=document.getElementById('jam');
  function updateClock(){
    const now=new Date();
    dateEl.textContent=new Intl.DateTimeFormat('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'}).format(now);
    timeEl.textContent=new Intl.DateTimeFormat('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'}).format(now);
  }
  updateClock(); setInterval(updateClock,1000);
  document.getElementById('year').textContent=new Date().getFullYear();

  const slides=[
    {src:'assets/10.jpeg',title:'Mendaki di antara awan',text:'Satu langkah demi satu langkah, menikmati perjalanan.'},
    {src:'assets/1.jpeg',title:'Jeda di tengah alam',text:'Menemukan tenang di tempat yang tak terduga.'},
    {src:'assets/5.jpeg',title:'Mengumpulkan kenangan',text:'Momen seru dari perjalanan yang ingin kusimpan.'},
    {src:'assets/7.jpeg',title:'Menjelajah kota',text:'Berhenti sejenak untuk menikmati suasana sekitar.'}
  ];
  let slideIndex=0;
  function showSlide(i){
    slideIndex=(i+slides.length)%slides.length;
    const s=slides[slideIndex],img=document.getElementById('galleryImage');
    img.style.opacity='.35';
    setTimeout(()=>{img.src=s.src;document.getElementById('galleryTitle').textContent=s.title;document.getElementById('galleryText').textContent=s.text;img.style.opacity='1'},120);
  }
  document.getElementById('galleryImage').style.transition='opacity .2s';
  document.getElementById('prevSlide').addEventListener('click',()=>showSlide(slideIndex-1));
  document.getElementById('nextSlide').addEventListener('click',()=>showSlide(slideIndex+1));
  document.getElementById('themeToggle').addEventListener('click',()=>{
    document.body.classList.toggle('dark');
    const icon=document.querySelector('#themeToggle i');
    icon.className=document.body.classList.contains('dark')?'bi bi-sun-fill':'bi bi-moon-stars-fill';
  });

  const articleSearch=document.getElementById('articleSearch');
  if(articleSearch){
    let searchTimer;
    function searchArticles(){
      const keyword=articleSearch.value.trim();
      clearTimeout(searchTimer);
      $.ajax({
        url:'article_search.php',
        type:'POST',
        data:{keyword},
        beforeSend:function(){
          $('#articleResults').html('<div class="text-center text-secondary py-4">Mencari artikel...</div>');
        },
        success:function(result){
          $('#articleResults').html(result);
        },
        error:function(){
          $('#articleResults').html('<div class="alert alert-danger text-center">Pencarian artikel gagal dijalankan.</div>');
        }
      });
    }
    articleSearch.addEventListener('input',()=>{
      clearTimeout(searchTimer);
      searchTimer=setTimeout(searchArticles,300);
    });
    document.getElementById('articleSearchButton').addEventListener('click',searchArticles);
  }
