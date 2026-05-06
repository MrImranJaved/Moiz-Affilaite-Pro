import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import {
	ToggleControl,
	TextControl,
	Button,
	Card,
	CardHeader,
	CardBody,
	Notice,
	Icon,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { 
    dashboard, 
    adminGeneric, 
    cog, 
    search, 
    help, 
    cloud, 
    external,
    update
} from '@wordpress/icons';

const App = () => {
	const [ settings, setSettings ] = useState( {
		fmtc_enabled: false,
		fmtc_api_key: '',
		awin_enabled: false,
		awin_api_key: '',
		cj_enabled: false,
		cj_api_key: '',
        feed_mode: 'mockup', // 'live' or 'mockup'
	} );
	const [ activeView, setActiveView ] = useState( 'dashboard' );
	const [ searchQuery, setSearchQuery ] = useState( '' );
	const [ isSaving, setIsSaving ] = useState( false );
	const [ isPulling, setIsPulling ] = useState( false );
	const [ notice, setNotice ] = useState( null );

	useEffect( () => {
		apiFetch( { path: '/moiz-affiliate/v1/settings' } ).then( ( data ) => {
			if ( data ) setSettings( { ...settings, ...data } );
		} );
	}, [] );

	const handleSave = () => {
		setIsSaving( true );
		apiFetch( {
			path: '/moiz-affiliate/v1/settings',
			method: 'POST',
			data: settings,
		} ).then( () => {
			setIsSaving( false );
			setNotice( {
				type: 'success',
				message: __( 'Settings saved successfully!', 'moiz-affiliate-pro' ),
			} );
		} );
	};

	const handlePullDeals = ( network ) => {
		setIsPulling( true );
		apiFetch( {
			path: '/moiz-affiliate/v1/pull-deals',
			method: 'POST',
			data: { network },
		} )
			.then( ( response ) => {
				setIsPulling( false );
				setNotice( { type: 'success', message: response.message } );
			} )
			.catch( ( err ) => {
				setIsPulling( false );
				setNotice( {
					type: 'error',
					message: err.message || __( 'Failed to pull deals.', 'moiz-affiliate-pro' ),
				} );
			} );
	};

	const docTopics = [
		{ 
            title: __( 'Getting Started', 'moiz-affiliate-pro' ), 
            content: __( 'Welcome to Moiz Affiliate Pro. Start by configuring your networks in the Settings tab.', 'moiz-affiliate-pro' ),
            tags: ['start', 'setup', 'welcome']
        },
		{ 
            title: __( 'Configuring FMTC', 'moiz-affiliate-pro' ), 
            content: __( 'To use FMTC, enter your API key in the Networks section. If you don\'t have one, switch to Mockup mode.', 'moiz-affiliate-pro' ),
            tags: ['fmtc', 'api', 'key']
        },
		{ 
            title: __( 'AWIN Integration', 'moiz-affiliate-pro' ), 
            content: __( 'AWIN requires a valid API key and Publisher ID. Ensure your account is active before pulling deals.', 'moiz-affiliate-pro' ),
            tags: ['awin', 'publisher']
        },
		{ 
            title: __( 'CJ (Commission Junction)', 'moiz-affiliate-pro' ), 
            content: __( 'Use your CJ Developer Key to sync your affiliate links directly into WooCommerce products.', 'moiz-affiliate-pro' ),
            tags: ['cj', 'developer']
        },
        { 
            title: __( 'Live vs Mockup Feed', 'moiz-affiliate-pro' ), 
            content: __( 'Mockup feed allows you to design your frontend without live API keys. Live feed pulls real-time data.', 'moiz-affiliate-pro' ),
            tags: ['live', 'mockup', 'test']
        },
	];

	const filteredDocs = docTopics.filter( doc => 
		doc.title.toLowerCase().includes( searchQuery.toLowerCase() ) ||
		doc.content.toLowerCase().includes( searchQuery.toLowerCase() ) ||
        doc.tags.some(tag => tag.includes(searchQuery.toLowerCase()))
	);

	const renderSidebar = () => (
		<aside className="moiz-sidebar">
			<div className="moiz-sidebar-logo">
				<div className="logo-icon">M</div>
				<h3>Affiliate Pro</h3>
			</div>
			<nav className="moiz-sidebar-nav">
				<div 
					className={ `moiz-nav-item ${ activeView === 'dashboard' ? 'is-active' : '' }` }
					onClick={ () => setActiveView( 'dashboard' ) }
				>
					<Icon icon={ dashboard } size={ 20 } />
					{ __( 'Dashboard', 'moiz-affiliate-pro' ) }
				</div>
				<div 
					className={ `moiz-nav-item ${ activeView === 'networks' ? 'is-active' : '' }` }
					onClick={ () => setActiveView( 'networks' ) }
				>
					<Icon icon={ cloud } size={ 20 } />
					{ __( 'Networks', 'moiz-affiliate-pro' ) }
				</div>
				<div 
					className={ `moiz-nav-item ${ activeView === 'docs' ? 'is-active' : '' }` }
					onClick={ () => setActiveView( 'docs' ) }
				>
					<Icon icon={ help } size={ 20 } />
					{ __( 'Documentation', 'moiz-affiliate-pro' ) }
				</div>
				<div 
					className={ `moiz-nav-item ${ activeView === 'settings' ? 'is-active' : '' }` }
					onClick={ () => setActiveView( 'settings' ) }
				>
					<Icon icon={ cog } size={ 20 } />
					{ __( 'Global Settings', 'moiz-affiliate-pro' ) }
				</div>
			</nav>
		</aside>
	);

	const renderDashboard = () => (
		<div className="moiz-animate-fade">
			<header className="moiz-view-header">
				<h2>{ __( 'Overview', 'moiz-affiliate-pro' ) }</h2>
				<p>{ __( 'Monitor your affiliate performance and network status.', 'moiz-affiliate-pro' ) }</p>
			</header>

			<div className="moiz-feed-config">
				<div className="moiz-feed-info">
					<h3>{ __( 'Feed Configuration', 'moiz-affiliate-pro' ) }</h3>
					<p>{ __( 'Current Mode: ', 'moiz-affiliate-pro' ) } <strong>{ settings.feed_mode === 'live' ? 'Live Data Feed' : 'Mockup / Demo Feed' }</strong></p>
				</div>
				<div className="moiz-toggle-group">
					<div 
						className={ `moiz-toggle-btn ${ settings.feed_mode === 'mockup' ? 'is-active' : '' }` }
						onClick={ () => setSettings( { ...settings, feed_mode: 'mockup' } ) }
					>
						{ __( 'Mockup', 'moiz-affiliate-pro' ) }
					</div>
					<div 
						className={ `moiz-toggle-btn ${ settings.feed_mode === 'live' ? 'is-active' : '' }` }
						onClick={ () => setSettings( { ...settings, feed_mode: 'live' } ) }
					>
						{ __( 'Live Feed', 'moiz-affiliate-pro' ) }
					</div>
				</div>
			</div>

			<div className="moiz-grid">
				<Card>
					<CardHeader><h3>{ __( 'FMTC Status', 'moiz-affiliate-pro' ) }</h3></CardHeader>
					<CardBody>
						<p>{ settings.fmtc_api_key ? '✅ Key Active' : '❌ No Key Found' }</p>
						<Button isSecondary onClick={ () => handlePullDeals('fmtc') }>{ __( 'Pull Deals', 'moiz-affiliate-pro' ) }</Button>
					</CardBody>
				</Card>
				<Card>
					<CardHeader><h3>{ __( 'AWIN Status', 'moiz-affiliate-pro' ) }</h3></CardHeader>
					<CardBody>
						<p>{ settings.awin_api_key ? '✅ Key Active' : '❌ No Key Found' }</p>
						<Button isSecondary onClick={ () => handlePullDeals('awin') }>{ __( 'Pull Deals', 'moiz-affiliate-pro' ) }</Button>
					</CardBody>
				</Card>
				<Card>
					<CardHeader><h3>{ __( 'CJ Status', 'moiz-affiliate-pro' ) }</h3></CardHeader>
					<CardBody>
						<p>{ settings.cj_api_key ? '✅ Key Active' : '❌ No Key Found' }</p>
						<Button isSecondary onClick={ () => handlePullDeals('cj') }>{ __( 'Pull Deals', 'moiz-affiliate-pro' ) }</Button>
					</CardBody>
				</Card>
			</div>
		</div>
	);

	const renderDocs = () => (
		<div className="moiz-animate-fade">
			<header className="moiz-view-header">
				<h2>{ __( 'Documentation', 'moiz-affiliate-pro' ) }</h2>
				<p>{ __( 'Search for help topics and configuration guides.', 'moiz-affiliate-pro' ) }</p>
			</header>

			<div className="moiz-search-box">
				<Icon icon={ search } className="moiz-search-icon" />
				<TextControl
					className="moiz-search-input"
					placeholder={ __( 'Search documentation...', 'moiz-affiliate-pro' ) }
					value={ searchQuery }
					onChange={ ( val ) => setSearchQuery( val ) }
				/>
			</div>

			<div className="moiz-doc-list">
				{ filteredDocs.length > 0 ? (
					filteredDocs.map( ( doc, i ) => (
						<div key={ i } className="moiz-doc-card">
							<h3>{ doc.title }</h3>
							<p>{ doc.content }</p>
						</div>
					) )
				) : (
					<p>{ __( 'No results found.', 'moiz-affiliate-pro' ) }</p>
				) }
			</div>
		</div>
	);

	const renderNetworks = () => (
		<div className="moiz-animate-fade">
			<header className="moiz-view-header">
				<h2>{ __( 'Network Integrations', 'moiz-affiliate-pro' ) }</h2>
				<p>{ __( 'Configure your API keys for each network.', 'moiz-affiliate-pro' ) }</p>
			</header>

			<div className="moiz-grid">
				<Card>
					<CardBody>
						<ToggleControl
							label="FMTC"
							checked={ settings.fmtc_enabled }
							onChange={ ( val ) => setSettings( { ...settings, fmtc_enabled: val } ) }
						/>
						<TextControl
							label="API Key"
							value={ settings.fmtc_api_key }
							onChange={ ( val ) => setSettings( { ...settings, fmtc_api_key: val } ) }
						/>
					</CardBody>
				</Card>
				<Card>
					<CardBody>
						<ToggleControl
							label="AWIN"
							checked={ settings.awin_enabled }
							onChange={ ( val ) => setSettings( { ...settings, awin_enabled: val } ) }
						/>
						<TextControl
							label="API Key"
							value={ settings.awin_api_key }
							onChange={ ( val ) => setSettings( { ...settings, awin_api_key: val } ) }
						/>
					</CardBody>
				</Card>
				<Card>
					<CardBody>
						<ToggleControl
							label="CJ"
							checked={ settings.cj_enabled }
							onChange={ ( val ) => setSettings( { ...settings, cj_enabled: val } ) }
						/>
						<TextControl
							label="Developer Key"
							value={ settings.cj_api_key }
							onChange={ ( val ) => setSettings( { ...settings, cj_api_key: val } ) }
						/>
					</CardBody>
				</Card>
			</div>

			<div style={{ marginTop: '30px' }}>
				<Button isPrimary onClick={ handleSave } isBusy={ isSaving }>{ __( 'Save Changes', 'moiz-affiliate-pro' ) }</Button>
			</div>
		</div>
	);

	return (
		<div className="moiz-affiliate-pro-admin">
			{ renderSidebar() }
			
			<main className="moiz-main-content">
				{ notice && (
					<Notice
						status={ notice.type }
						onRemove={ () => setNotice( null ) }
						className="moiz-notice"
					>
						{ notice.message }
					</Notice>
				) }

				{ activeView === 'dashboard' && renderDashboard() }
				{ activeView === 'networks' && renderNetworks() }
				{ activeView === 'docs' && renderDocs() }
				{ activeView === 'settings' && (
					<div className="moiz-animate-fade">
						<header className="moiz-view-header">
							<h2>{ __( 'Global Settings', 'moiz-affiliate-pro' ) }</h2>
							<p>{ __( 'General plugin configuration.', 'moiz-affiliate-pro' ) }</p>
						</header>
						<Card><CardBody><p>{ __( 'No global settings yet.', 'moiz-affiliate-pro' ) }</p></CardBody></Card>
					</div>
				) }
			</main>
		</div>
	);
};

export default App;
