import { render } from '@wordpress/element';
import App from './App';
import './style.css';

/**
 * Initialize the React application.
 */
document.addEventListener( 'DOMContentLoaded', () => {
	const rootElement = document.getElementById( 'moiz-affiliate-pro-root' );
	if ( rootElement ) {
		render( <App />, rootElement );
	}
} );
