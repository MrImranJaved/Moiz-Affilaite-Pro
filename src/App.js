import { useState, useEffect } from '@wordpress/element';
import { 
    TabPanel, 
    Panel, 
    PanelBody, 
    PanelRow, 
    ToggleControl, 
    TextControl, 
    Button,
    Card,
    CardHeader,
    CardBody,
    CardFooter
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const App = () => {
    const [settings, setSettings] = useState({
        fmtc_enabled: false,
        fmtc_api_key: '',
        awin_enabled: false,
        awin_api_key: '',
        cj_enabled: false,
        cj_api_key: ''
    });

    const handleSave = () => {
        console.log('Saving settings:', settings);
        // Logic to save settings via REST API
    };

    const tabs = [
        {
            name: 'dashboard',
            title: __('Dashboard', 'moiz-affiliate-pro'),
            className: 'tab-dashboard'
        },
        {
            name: 'networks',
            title: __('Networks', 'moiz-affiliate-pro'),
            className: 'tab-networks'
        },
        {
            name: 'products',
            title: __('Product Sync', 'moiz-affiliate-pro'),
            className: 'tab-products'
        },
        {
            name: 'settings',
            title: __('Settings', 'moiz-affiliate-pro'),
            className: 'tab-settings'
        }
    ];

    return (
        <div className="moiz-affiliate-pro-admin">
            <header className="admin-header">
                <h1>{__('Affiliate Pro Dashboard', 'moiz-affiliate-pro')}</h1>
                <p>{__('Manage your WooCommerce Affiliate Engine', 'moiz-affiliate-pro')}</p>
            </header>

            <TabPanel
                className="moiz-tabs"
                activeClass="is-active"
                tabs={tabs}
            >
                {(tab) => {
                    if (tab.name === 'networks') {
                        return (
                            <div className="tab-content">
                                <Card>
                                    <CardHeader><h2>{__('Network Integrations', 'moiz-affiliate-pro')}</h2></CardHeader>
                                    <CardBody>
                                        <Panel>
                                            <PanelBody title="FMTC Integration" initialOpen={true}>
                                                <ToggleControl
                                                    label={__('Enable FMTC', 'moiz-affiliate-pro')}
                                                    checked={settings.fmtc_enabled}
                                                    onChange={(val) => setSettings({ ...settings, fmtc_enabled: val })}
                                                />
                                                <TextControl
                                                    label={__('API Key', 'moiz-affiliate-pro')}
                                                    value={settings.fmtc_api_key}
                                                    onChange={(val) => setSettings({ ...settings, fmtc_api_key: val })}
                                                />
                                                {settings.fmtc_api_key && (
                                                    <div className="network-status validated">
                                                        <span className="status-dot"></span>
                                                        {__('Network Validated - Ready to pull deals', 'moiz-affiliate-pro')}
                                                        <Button isSecondary variant="small" onClick={() => console.log('Pulling FMTC deals...')}>
                                                            {__('Pull Latest Deals', 'moiz-affiliate-pro')}
                                                        </Button>
                                                    </div>
                                                )}
                                            </PanelBody>
                                            <PanelBody title="AWIN Integration" initialOpen={false}>
                                                <ToggleControl
                                                    label={__('Enable AWIN', 'moiz-affiliate-pro')}
                                                    checked={settings.awin_enabled}
                                                    onChange={(val) => setSettings({ ...settings, awin_enabled: val })}
                                                />
                                            </PanelBody>
                                        </Panel>
                                    </CardBody>
                                    <CardFooter>
                                        <Button isPrimary onClick={handleSave}>{__('Save Network Settings', 'moiz-affiliate-pro')}</Button>
                                    </CardFooter>
                                </Card>
                            </div>
                        );
                    }
                    return <div className="tab-content"><p>{__('Coming soon...', 'moiz-affiliate-pro')}</p></div>;
                }}
            </TabPanel>
        </div>
    );
};

export default App;
