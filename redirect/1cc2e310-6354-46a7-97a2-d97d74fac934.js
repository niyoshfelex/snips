
const Koa = require('koa');
const urlLib = require('url');
const app = new Koa();

// Only allow safe relative paths; reject absolute/external URLs (open redirect).
function safeRedirectTarget(target) {
	if (typeof target !== 'string') return '/';
	// Must be a site-relative path: start with a single '/', not '//' or '/\'.
	if (target.startsWith('/') && !target.startsWith('//') && !target.startsWith('/\\')) {
		return target;
	}
	return '/';
}

app.use(async ctx => {
	var url = safeRedirectTarget(ctx.query.target);
	ctx.redirect(url);
});

app.listen(3000);