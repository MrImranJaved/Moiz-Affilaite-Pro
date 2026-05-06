import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import {
	TabPanel,
	Panel,
	PanelBody,
	ToggleControl,
	TextControl,
	Button,
	Card,
	CardHeader,
	CardBody,
	CardFooter,
	Notice,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const App = () => {
	const [ settings, setSettings ] = useState( {
		fmtc_enabled: false,
		fmtc_api_key: '',
		awin_enabled: false,
		awin_api_key: '',
		cj_enabled: false,
		cj_api_key: '',
	} );
	const [ isSaving, setIsSaving ] = useState( false );
	const [ isPulling, setIsPulling ] = useState( false );
	const [ notice, setNotice ] = useState( null );

	useEffect( () => {
		apiFetch( { path: '/moiz-affiliate/v1/settings' } ).then( ( data ) => {
			if ( data ) setSettings( data );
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
				message: __(
					'Settings saved successfully!',
					'moiz-affiliate-pro'
				),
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
					message:
						err.message ||
						__( 'Failed to pull deals.', 'moiz-affiliate-pro' ),
				} );
			} );
	};

	const tabs = [
		{
			name: 'dashboard',
			title: __( 'Dashboard', 'moiz-affiliate-pro' ),
			className: 'tab-dashboard',
		},
		{
			name: 'networks',
			title: __( 'Networks', 'moiz-affiliate-pro' ),
			className: 'tab-networks',
		},
		{
			name: 'products',
			title: __( 'Product Sync', 'moiz-affiliate-pro' ),
			className: 'tab-products',
		},
		{
			name: 'settings',
			title: __( 'Settings', 'moiz-affiliate-pro' ),
			className: 'tab-settings',
		},
	];

	return (
		<div className="moiz-affiliate-pro-admin">
			<header className="admin-header">
				<h1>
					{ __( 'Affiliate Pro Dashboard', 'moiz-affiliate-pro' ) }
				</h1>
				<p>
					{ __(
						'Manage your WooCommerce Affiliate Engine',
						'moiz-affiliate-pro'
					) }
				</p>
			</header>

			{ notice && (
				<Notice
					status={ notice.type }
					onRemove={ () => setNotice( null ) }
					className="moiz-notice"
				>
					{ notice.message }
				</Notice>
			) }

			<TabPanel
				className="moiz-tabs"
				activeClass="is-active"
				tabs={ tabs }
			>
				{ ( tab ) => {
					if ( tab.name === 'networks' ) {
						return (
							<div className="tab-content">
								<Card>
									<CardHeader>
										<h2>
											{ __(
												'Network Integrations',
												'moiz-affiliate-pro'
											) }
										</h2>
									</CardHeader>
									<CardBody>
										<Panel>
											<PanelBody
												title="FMTC Integration"
												initialOpen={ true }
											>
												<ToggleControl
													label={ __(
														'Enable FMTC',
														'moiz-affiliate-pro'
													) }
													checked={
														settings.fmtc_enabled
													}
													onChange={ ( val ) =>
														setSettings( {
															...settings,
															fmtc_enabled: val,
														} )
													}
												/>
												<TextControl
													label={ __(
														'API Key',
														'moiz-affiliate-pro'
													) }
													value={
														settings.fmtc_api_key
													}
													onChange={ ( val ) =>
														setSettings( {
															...settings,
															fmtc_api_key: val,
														} )
													}
												/>
												<div className="network-status validated">
													<span className="status-dot"></span>
													{ settings.fmtc_api_key
														? __(
																'Network Validated - Ready to pull deals',
																'moiz-affiliate-pro'
														  )
														: __(
																'Demo Mode - Click below to test with mock data',
																'moiz-affiliate-pro'
														  ) }
													<Button
														isSecondary
														variant="small"
														onClick={ () =>
															handlePullDeals(
																'fmtc'
															)
														}
														isBusy={ isPulling }
														disabled={ isPulling }
													>
														{ __(
															'Pull Latest Deals',
															'moiz-affiliate-pro'
														) }
													</Button>
												</div>
											</PanelBody>
											<PanelBody
												title="AWIN Integration"
												initialOpen={ false }
											>
												<ToggleControl
													label={ __(
														'Enable AWIN',
														'moiz-affiliate-pro'
													) }
													checked={
														settings.awin_enabled
													}
													onChange={ ( val ) =>
														setSettings( {
															...settings,
															awin_enabled: val,
														} )
													}
												/>
												<TextControl
													label={ __(
														'AWIN API Key',
														'moiz-affiliate-pro'
													) }
													value={
														settings.awin_api_key
													}
													onChange={ ( val ) =>
														setSettings( {
															...settings,
															awin_api_key: val,
														} )
													}
												/>
												<div className="network-status validated">
													<span className="status-dot"></span>
													<Button
														isSecondary
														variant="small"
														onClick={ () =>
															handlePullDeals(
																'awin'
															)
														}
														isBusy={ isPulling }
														disabled={
															isPulling ||
															! settings.awin_api_key
														}
													>
														{ __(
															'Pull AWIN Deals',
															'moiz-affiliate-pro'
														) }
													</Button>
												</div>
											</PanelBody>
											<PanelBody
												title="CJ Integration"
												initialOpen={ false }
											>
												<ToggleControl
													label={ __(
														'Enable CJ',
														'moiz-affiliate-pro'
													) }
													checked={
														settings.cj_enabled
													}
													onChange={ ( val ) =>
														setSettings( {
															...settings,
															cj_enabled: val,
														} )
													}
												/>
												<TextControl
													label={ __(
														'CJ Developer Key',
														'moiz-affiliate-pro'
													) }
													value={
														settings.cj_api_key
													}
													onChange={ ( val ) =>
														setSettings( {
															...settings,
															cj_api_key: val,
														} )
													}
												/>
												<div className="network-status validated">
													<span className="status-dot"></span>
													<Button
														isSecondary
														variant="small"
														onClick={ () =>
															handlePullDeals(
																'cj'
															)
														}
														isBusy={ isPulling }
														disabled={
															isPulling ||
															! settings.cj_api_key
														}
													>
														{ __(
															'Pull CJ Deals',
															'moiz-affiliate-pro'
														) }
													</Button>
												</div>
											</PanelBody>
										</Panel>
									</CardBody>
									<CardFooter>
										<Button
											isPrimary
											onClick={ handleSave }
											isBusy={ isSaving }
											disabled={ isSaving }
										>
											{ __(
												'Save Network Settings',
												'moiz-affiliate-pro'
											) }
										</Button>
									</CardFooter>
								</Card>
							</div>
						);
					}
					return (
						<div className="tab-content">
							<p>
								{ __( 'Coming soon…', 'moiz-affiliate-pro' ) }
							</p>
						</div>
					);
				} }
			</TabPanel>
		</div>
	);
};

export default App;
