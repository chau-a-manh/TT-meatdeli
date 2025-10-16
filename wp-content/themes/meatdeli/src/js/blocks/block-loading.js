
export default () => {
	 const startTime = Date.now();

  window.addEventListener('load', function() {
    const elapsed = Date.now() - startTime;
    const minDelay = 1000;

    const remaining = Math.max(0, minDelay - elapsed);
    setTimeout(() => {
      document.body.classList.add('loaded');
    }, remaining);
  });
}