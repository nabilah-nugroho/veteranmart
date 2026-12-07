export function refreshOnReview(refresh) {
    let channel;
    const listen = () => {
        if ('BroadcastChannel' in window) {
            channel = new BroadcastChannel('veteranmart-reviews');
            channel.onmessage = refresh;
        }
    };

    listen();
    window.addEventListener('pagehide', () => channel?.close());
    window.addEventListener('pageshow', event => {
        if (event.persisted) {
            listen();
            refresh();
        }
    });
}
