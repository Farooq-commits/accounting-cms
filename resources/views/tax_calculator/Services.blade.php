@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title">Services Tax Calculator </h4>
            <p class="card-description">Calculate your tax</p>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Total Amount  </label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="TotalAmount" id="TotalAmount" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Province </label>
                        <div class="col-sm-9">
                            <select class="form-control" id="tax" name="tax">
                                <option selected value="Select Option">Select Option</option>
                                <option value="Panjab">Panjab</option>
                                <option value="Sindh">Sindh</option>
                                <option value="Balochistan">Balochistan</option>
                                <option value="Capital">Capital Territory</option>
                            
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option1" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property1" name="Property1">
                                <option value="5">Hotels, motels and guest houses.  </option>
                                <option value="16">Hotels, motels and guest houses. Rooms more than 20  </option>
                                <option value="5">Marriage halls and lawns (by whatever name called) including pandal and shamiana services. | code: 9801.3 </option>
                                <option value="16">Clubs including race clubs and their membership services including services, facilities or advantages, for a subscription or any other amount, to their members. | code: 9801.4</option>
                                <option value="5">Catering services (including all ancillary/allied services such as floral or other decoration, furnishing of space whether or not involving rental of equipment and accessories). | code: 9801.5</option>
                                <option value="16">[132][Advertisement on television and radio or advertisement services showcasing of any product</option>
                                <option value="16">service  in  video programmes, television programmes or motion pictures or music albums, excluding advertisements: </option>
                                <option value="16">financed out of funds provided by a Government under an agreement of foreign grant-in-aid</option>
                                <option value="16">conveying public service message, if telecast on television by the World Wide Fund for Nature (WWF) or United Nations Children’s Fund (UNICEF).]</option>
                                <option value="16">(a) customs agents; (b) ship chandlers; and (c) stevedores. | Code: 9805.4000 9805.8000 and 
                                    9805.2000</option>


                                <option value="16">Courier services [134][including [135][express cargo or logistic services or] cargo services by road passenger transportation businesses [136][including any cash collection incidental thereto] and transportation through pipeline and conduit services.]</option>
                                <option value="">Advertisement on a cable television.</option>

                                <option value="19.5">fixed line voice telephone service;</option>
                                <option value="19.5">wireless telephone; </option>
                                <option value="19.5">cellular telephone;</option>
                                <option value="19.5">wireless local loop telephone</option>
                                <option value="19.5">video telephone; </option>
                                <option value="19.5">payphone cards;</option>
                                <option value="19.5">pre-paid calling cards;</option>
                                <option value="19.5">voice mail service;</option>
                                <option value="19.5">messaging service;</option>
                                <option value="19.5">short message service (SMS);</option>
                                <option value="19.5">multimedia message service (MMS); </option>
                                <option value="19.5">bandwidth services used for voice and video telecommunication services– </option>
                                <option value="19.5">copper line based;</option>
                                <option value="19.5">fiber-optic based; </option>
                                <option value="19.5">co-axial cable based; </option>
                                <option value="19.5">microwave based;</option>
                                <option value="19.5">satellite based; </option>
                                <option value="19.5">telegraph;</option>
                                <option value="19.5">telex; </option>
                                <option value="19.5">telefax; </option>
                                <option value="19.5">store and forward fax services; </option>
                                <option value="19.5">audio-text services;</option>
                                <option value="19.5">tele-text services;</option>
                                <option value="19.5">trunk radio services;</option>
                                <option value="19.5">paging services;</option>
                                <option value="19.5">voice paging services;</option>
                                <option value="19.5">radio paging services;</option>
                                <option value="19.5">vehicle [138][and other] tracking services;</option>
                                <option value="19.5">burglar [139][and security] alarm services; </option>
                                <option value="19.5">[140][(z) (i) internet services, whether dialup or broadband, including email services, data communication network services (DCNS) and value added data services; 
                                    such charges payable on the international leased lines or bandwidth services used by: </option>
                                <option value="19.5">software exporting firms registered with Pakistan Software Export Board;</option>
                                <option value="19.5">data and internet service providers licensed  by  the  Pakistan</option>
                                <option value="19.5">Telecommunication Authority</option>
                                <option value="19.5">such charges payable on the international leased lines used by the software exporting firms registered with Pakistan Software</option>
                                <option value="19.5">Export Board for software exports.</option>
                                <option value="0">[144][Services provided in respect of insurance to a policy holder by an insurer, including a reinsurer for:</option>

                                <option value="5">fire insurance;</option>
                                <option value="5">goods insurance;</option>
                                <option value="5">health insurance; </option>
                                <option value="5">life insurance;</option>
                                <option value="5">marine insurance; </option>
                                <option value="5">theft insurance; and (g) any other insurance. 

                                    EXCLUDING:  
                                   marine insurance for export; and 
                                   
                                   crop insurance.]</option>

                                <option value="16">(gross 
                                    premium 
                                     paid) fire insurance, goods insurance, health insurance, life insurance, marine insurance; 
                                     </option>
                                

                                <option value="16">[147][Services provided by banking companies, cooperative  financing 
                                    societies, modarbas, musharikas, ijarahs, leasing companies, non-banking financial institutions and other persons, businesses or enterprises providing or dealing in any such services.]</option>

                                <option value="16">Services provided by the stock brokers. | code: 9819.1</option>
                                <option value="16">Services provided by shipping agents | code: 9805.1</option>

                                <option value="5">(payment through debit/credit cards or QR code) Services provided by restaurants [150][including cafes, food (including ice-cream) parlors, coffee houses, coffee shops, deras, food huts, eateries, resorts and similar cooked, prepared or ready-to-eat food service outlets etc].</option>
                                <option value="16">(other payment methods) Services provided by restaurants [150][including cafes, food (including ice-cream) parlors, coffee houses, coffee shops, deras, food huts, eateries, resorts and similar cooked, prepared or ready-to-eat food service outlets etc].</option>

                                
                                <option value="16">[155][All kinds of advertisement services including advertisements on hoarding boards, pole signs and sign boards and on closed circuit TV, websites or internet, </option>
                                <option value="16">advertisements through brand activation in any mode, advertisement on moving vehicles, aerial advertising, advertisement through provision of space or time,</option>
                                <option value="16">n bill-boards, public places, buildings, conveyances, cell phones, automated teller machines, or through offering product exclusivity in any manner.]</option>

                                <option value="16">Franchise service [159][including intellectual property rights services [160][and licensing services]].</option>




                                <option value="5">(without input tax adjustment ) [164][Construction services and services provided by contractors of building (including water supply, gas supply and sanitary works), roads and bridges, electrical and mechanical works (including air conditioning), horticultural works, multi-discipline works (including turn-key projects) and similar other works but: </option>
                                <option value="16">[164][Construction services and services provided by contractors of building (including water supply, gas supply and sanitary works), roads and bridges, electrical and mechanical works (including air conditioning), horticultural works, multi-discipline works (including turn-key projects) and similar other works but: </option>

                                {{-- added by js later --}}
                                <option value="101">[170][Services provided by property developers, builders and promoters (including their allied services); Excluding: Affordable housing services</option>
                                <option value="102">(for land development ) [170][Services provided by property developers, builders and promoters (including their allied services); Excluding: Affordable housing services</option>



                                <option value="">provided under Government sponsored housing programs.]</option>
                                <option value="">Services provided by persons engaged in contractual execution of [172][works] or furnishing supplies</option>

                                <option value="5">[175][Services provided for personal care by beauty parlors, salons, clinics, sliming clinics, spas (including saunas, Turkish baths and Jacuzzi) and similar other establishments [176]</option>
                                <option value="16">Management consultancy services including fund and asset [179][(including  investment)]  managements services.</option>
                                <option value="16">Services provided by port operators (including airports and dryports) and allied services provided at ports and services provided by terminal operators including services in respect of public bonded warehouses. 
                                </option>

                                <option value="">Freight forwarding agents.</option>

                                <option value="5">[182][Information technology-enabled or information technology based services including software development, software customization, software maintenance, system support, system assembly, system integration, system designing and architecture, system analysis, system development, system operation, system maintenance, system up-gradation and modification, data warehousing or management, data entry operations, data migration or transfer, system security or protection, web designing, web development, web hosting, network designing, services relating to enterprise resource or management planning (including marketing of products), development and sale of smart phone applications or games, graphics designing, medical transcription, remote monitoring, telemedicine, insurance claim processing, online retrieval and database access or retrieval service.] 
Explanation: This entry includes and shall be deemed to have always included real estate aggregators.</option>

                                <option value="16">Services provided by technical, scientific & engineering consultants [185][including technical inspection and certification services, quality control (standards’ certification), technical analysis and testing, erection, commissioning and installation services].</option>
                                <option value="16">[187][Services provided by other consultants (by whatever name called or treated, whether as consultant or otherwise) including human resource and personnel</option>

                                <option value="">development services, exhibition or convention services [188][including provision of space, equipment, accessories and other allied services], event management services (whole range and variety of their services regardless of separate or individual classification thereof), valuation services, evaluation services (including competency and eligibility testing services), certification, verification and equivalence services, market research services, marketing or sales services (including marketing agencies and on line marketing or sales services), surveyors services, training or coaching services (other than general education services) and credit rating services.]</option>
                                <option value="5">Services provided by tour operators [191][and travel agents including all their allied services or facilities] (other than Hajj and Urnrah).</option>

                                <option value="5">(without input tax adjustment) Manpower recruitment agents [194][including labour and manpower supplies].</option>
                                <option value="16">Manpower recruitment agents [194][including labour and manpower supplies].</option>


                                <option value="16">Services provided by security agency</option>

                                <option value="16">Services provided in respect of mining of minerals, oil & gas including related surveys and allied activities.</option>
                                <option value="16">Services provided by advertising agents</option>
                                <option value="16">[196][Services provided by a registrar to an issue, share transfer or depository services including services provided through manual or electronic book-entry system used to record and maintain securities and to 
                                    register the transfer of shares, securities and derivatives (including investor account services, trustee or custodial services, share registrar services and their allied or connected services).]</option>
                                <option value="16">Services provided by business support services [198][including business auxiliary services].</option>
                                <option value="5">Services provided by property dealers [200][and realtors].</option>

                                <option value="5">Services provided by fashion designers [203][including use of brand name, logo or house mark (whether or not registered) in the manufacturing or trading of products] [204][whether relating to textile, leather, jewellery or  other product regimes including allied services such as cutting, stitching, printing, manufacturing, fabrication, assembly, embellishment, adornments, display (including marketing, packing and delivery etc.)]</option>
                                <option value="5">Services provided by architects, town planners, [208][landscapers, landscape</option>
                                <option value="0">designers], [209][interior decorators and interior designers]</option>

                                <option value="5">(without input tax adjustment ) Services provided in respect of rent-acar [212][(including renting of all 
                                    categories of vehicles meant for transportation of persons)]</option>
                                <option value="16">Services provided in respect of rent-acar [212][(including renting of all 
                                        categories of vehicles meant for transportation of persons)]</option>

                                <option value="5">(without input tax adjustment ) Services provided by car/automobile dealers.</option>
                                <option value="16">Services provided by car/automobile dealers.</option>
                                

                                <option value="5">Services provided in respect of manufacturing or processing on toll or job basis (against processing on conversion charges) [217][including industrial and commercial packaging services and similar outsourcing of industrial or commercial processes].</option>
                                <option value="16">Services provided by specialized workshops or undertakings (auto-workshops; workshops for industrial machinery, construction and earth-moving machinery or other special purpose machinery etc; workshops for electric or electronic equipments or appliances etc. including computer hardware; car washing or similar service stations and other workshops).</option>
                                <option value="16">Services provided for specified purposes including fumigation services, maintenance and repair (including building and equipment maintenance and repair including after sale services) or cleaning services [221][including collection and processing of domestic waste and street cleaning services], janitorial services, dredging or desilting services and other similar services etc.</option>
                                <option value="5">(without input tax adjustment ) Brokerage (other than stock) and indenting services including commission agents, under-writers and auctioneers.</option>
                                <option value="16">Brokerage (other than stock) and indenting services including commission agents, under-writers and auctioneers.</option>


                                <option value="16">Call centres.</option>
                                <option value="16">Services provided by laboratories other than services relating to pathological or diagnostic tests [226][exclusively for medical treatment purposes].</option>
                                <option value="5">Services provided in specified fields such as health care, gym, physical fitness, indoor sports, games, [227][amusement parks, arcades and other recreation facilities,] and body or sauna massage etc.</option>
                                <option value="5">Services provided by laundries and dry cleaners.</option>
                                <option value="5">Services provided by cable TV operators.</option>
                                <option value="16">Services provided by TV or radio program producers or production houses.</option>
                                <option value="16">Services in relation to transport of goods other than water, through pipeline, conduit [232][, transmission lines] or any other medium (other than inland carriage of goods by road otherwise taxable or chargeable to tax as such).</option>
                                <option value="16">Services provided by persons for [233][* * * *] carriage of goods by rail or road. [234][* * * *]</option>
                                <option value="16">Visa processing services including advisory or consultancy services for foreign education or for migration, visa application filing, services provided by document collection centres and subsequent assistance in visa processing (including all ancillary services).</option>
                                <option value="5">Services in relation to supply of tangible goods including machinery, equipment and appliances for use, without transferring right of possession and effective control of such machinery, equipment and appliances.</option>
                                <option value="16">Public relation services including communication services and services provided by public relations or media management businesses, communication specialists, media researchers, and services provided by opinion poll agencies.</option>
                                <option value="5">(without input tax adjustment ) Services provided by accountants (including practicing chartered or cost accountants), auditors, actuaries, tax consultants (by whatever name called), practicing company secretaries, receivers, liquidators, auctioneers and corporate law consultants, whether individual or otherwise.</option>
                                <option value="16">Services provided by accountants (including practicing chartered or cost accountants), auditors, actuaries, tax consultants (by whatever name called), practicing company secretaries, receivers, liquidators, auctioneers and corporate law consultants, whether individual or otherwise.</option>
                                

                                <option value="16">Domestic transportation of goods by air (other than courier services otherwise taxable or chargeable to tax as such)</option>
                                <option value="5">Facilities for travel originating from Punjab by Air for domestic and international travel. 
                                    EXCLUDING: 
                                    Air travel services provided to Hajj or Umrah passengers, diplomats and supernumerary crew.</option>
                                <option value="5">Chartered flight services within or originating from the Punjab.</option>
                                <option value="16">[239][Debt Collection, rent collection and similar other recovery or collection services including right to</option>
                                <option value="0">collect the toll or fee or regulatory fee or duty or any other similar collection]</option>
                                <option value="16">Supply chain management or distribution (including delivery) services.</option>
                                <option value="5">Services provided by photography studios and event or occasion photographers/film-makers 
                                    EXCLUDING: 
                                    Non-corporate (individual) photographers operating from small road-side shops declared as such by the Authority</option>
                                <option value="16">Sponsorship services.</option>
                                <option value="5">[242][Services provided by skin and laser clinics, cosmetic and plastic surgeons and hair transplant services including consultation services. 
                                    Excluding: 
                                    Services provided to acid or burn victims.]</option>
                                <option value="5">[244][Services provided by warehouses or depots for storage or cold storages including letting of space for storages. 
                                    Excluding: 
                                    Storage of agriculture produce for the person’s own consumption.]</option>
                                <option value="5">Services provided by Packers including handling and packaging services.</option>
                                <option value="5">Parking services</option>
                                <option value="5">Dress designing and stitching services.</option>
                                <option value="5">Rental of bulldozers, excavators, cranes, construction equipment, Scaffolding, framework and shuttering, generators, storage containers, Refrigerator, shelf or rack renting, etc</option>
                                <option value="5">Services in respect of treatment of textile, leather but not limited to Dyeing services, Edging and cutting, cloth treating, water proofing, Embroidery, Engraving, Fabric bleaching, Knitting, Leather staining, Leather working, Pre-shrinking, Colour separation services, pattern printing and shoe making services.</option>
                                <option value="5">Apartment house management, real estate management and services of rent collection.</option>
                                <option value="0">Medical consultation/ visit fee exceeding Rs.1,500 per consultation/ visit of doctors, medical practitioners and medical specialists. 

                                    Bed/ room charges of hospitals exceeding 
                                    
                                    Rs.6,000/- per day per bed / room</option>
                                <option value="4">Ride-Hailing Services 
                                    Explanation: This entry includes and shall be deemed to have always included cab aggregators</option>
                                <option value="0">Entertainment services (including cinemas, theatres, concerts, circus, sports events, races, film, fashion shows and mobile stage shows)</option>








                 
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option2" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property2" name="Property2">
                                <option value="19.5">Telecommunication services. | Code : 98.12 </option>
                                <option value="16">Services provided or rendered by hotels, restaurants, marriage halls, lawns, clubs and caterers. | Code : 98.01 </option>
                                <option value="16">Advertisement | Code : 98.02 </option>
                                <option value="16">Stevedores | Code : 9805.2 </option>
                                <option value="0">Customs Agents | Code : 9805.4 </option>
                                <option value="0">Ship chandlers | Code : 9805.8 </option>
                                <option value="16">Courier services | Code : 9808 </option>
                                <option value="16">Services provided or rendered by banking companies, insurance companies, cooperative financing societies, modarabas, musharikas, leasing companies, foreign exchange dealers, non-banking financial institutions and other persons dealing in any such services. | Code : 98.13 </option>
                                <option value="16">Services provided or rendered by specified persons or businesses | Code : 98.19 </option>
                                <option value="0">Stockbrokers | Code : 9819.1</option>
                                
                                <option value="0">Services provided by terminal operators except terminal fee charges</option>


                                <option value="16">Services provided or rendered by restaurants | Code : 9801.2 </option>
                                <option value="0">Ancillary services provided or rendered by hotels, restaurants, caterers | Code : 9801.6 </option>
                                <option value="0">Other Advertisements like on web/internet etc.  </option>
                                <option value="0">Ship management service | Code : 9805.21 </option>
                                <option value="0">Freight forwarding agents | Code : 9805.3 </option>

                                <option value="0">Services provided or rendered by property developers or promoters for: a) Development of purchased or leased land for conversion into residential or commercial plots. b) Construction of residential or commercial units. | Code : 9807 </option>

                                <option value="0">Services provided or rendered by persons engaged in contractual execution of work or furnishing supplies. | Code : 9809 </option>
                                <option value="0">Service provided or rendered by a foreign exchange dealer or exchange company or money changer | Code : 9813.9 </option>
                                <option value="0">Money exchanger | Code : 9819.2 </option>
                                <option value="0">Construction services | Code : 9824 </option>

                                <option value="16">Franchise services | Code : 9823 </option>
                                <option value="0">Shipping agents | Code : 9805.1 </option>

                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option3" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property3" name="Property3">
                                <option value="0">Telecommunication services: | Code: 98.12 </option>
                                <option value="19.5">Telephone services. | Code: 9812.1000 </option>

                                <option value="19.5">Fixed line voice telephone services | Code: 9812.1100</option>
                                <option value="19.5">Wireless telephone | Code: 9812.1200</option>
                                <option value="19.5">Cellular telephone | Code: 9812.1210</option>
                                <option value="19.5">Wireless Local Loop telephone | Code: 9812.1220</option>
                                <option value="19.5">Video telephone | Code: 9812.1300</option>
                                <option value="19.5">Payphone cards | Code: 9812.1400</option>
                                <option value="19.5">Prepaid calling cards | Code: 9812.1500</option>
                                <option value="19.5">Voice mail service | Code: 9812.1600</option>
                                <option value="19.5">Messaging service | Code: 9812.1700</option>
                                <option value="19.5">Short Message service (SMS) | Code: 9812.1710</option>
                                <option value="19.5">Multimedia message service (MMS) | Code: 9812.1720</option>
                                <option value="19.5">Shifting of telephone connection | Code: 9812.1910</option>
                                <option value="19.5">Installation of telephone extension | Code: 9812.1920</option>
                                <option value="19.5">Provision of telephone extension | Code: 9812.1930</option>
                                <option value="19.5">Changing of telephone connection | Code: 9812.1940</option>
                                <option value="19.5">Conversion of NWD connection to Non-NWD or vice versa | Code: 9812.1950</option>
                                <option value="19.5">Cost of telephone set | Code: 9812.1960</option>
                                <option value="19.5">Restoration of telephone connection | Code: 9812.1970</option>
                                <option value="19.5">Bandwidth services | Code: 9812.2000</option>
                                <option value="19.5">Copper line based | Code: 9812.2100</option>
                                <option value="19.5">Fiber-optic based | Code: 9812.2200</option>
                                <option value="19.5">Co-axial cable based | Code: 9812.2300</option>
                                <option value="19.5">Microwave based | Code: 9812.2400</option>
                                <option value="19.5">Satellite based | Code: 9812.2500</option>
                                <option value="19.5">Voice over IP services | Code: 9812.2600</option>
                                <option value="19.5">Telegraph | Code: 9812.3000</option>
                                <option value="19.5">Telex | Code: 9812.4000</option>
                                <option value="19.5">Tele-fax | Code: 9812.5000</option>
                                <option value="19.5">Store and forward fax services | Code: 9812.5010</option>
                                <option value="19.5">Internet services | Code: 9812.6000</option>
                                <option value="19.5">Internet services including email services | Code: 9812.6010</option>
                                <option value="19.5">Dial-up internet services | Code: 9812.6020</option>
                                <option value="19.5">Broadband services for DSL connection | Code: 9812.6030</option>
                                <option value="19.5">Copper line based | Code: 9812.6040</option>
                                <option value="19.5">Fiber-optic based | Code: 9812.6050</option>
                                <option value="19.5">Co-axial cable based | Code: 9812.6060</option>
                                <option value="19.5">Wireless based | Code: 9812.6070</option>
                                <option value="19.5">Satellite based | Code: 9812.6080</option>
                                <option value="19.5">Internet/email/Data/SMS/MMS services on WLL networks | Code: 9812.6090</option>
                                <option value="19.5">Internet/email/Data/SMS/MMS services on cellular mobile networks | Code: 9812.6100</option>

                                <option value="19.5">Data Communication Network services (DCNS) | Code: 9812.6200</option>
                                <option value="19.5">Copper Line based | Code: 9812.6210</option>
                                <option value="19.5">Co-axial cable based | Code: 9812.6220</option>
                                <option value="19.5">Fiber-optic based | Code: 9812.6230</option>
                                <option value="19.5">Wireless/Radio based | Code: 9812.6240</option>
                                <option value="19.5">Satellite based | Code: 9812.6250</option>
                                <option value="19.5">Value added data services | Code: 9812.6300</option>
                                <option value="19.5">Virtual private Network services (VPN) | Code: 9812.6310</option>
                                <option value="19.5">Digital Signature service | Code: 9812.6320</option>
                                <option value="19.5">Audio text services | Code: 9812.9000</option>
                                <option value="19.5">Tele-text services | Code: 9812.9100</option>
                                <option value="19.5">Trunk radio services | Code: 9812.9200</option>
                                <option value="19.5">Paging services | Code: 9812.9300</option>
                                <option value="19.5">Voice paging services | Code: 9812.9400</option>
                                <option value="19.5">Radio paging services | Code: 9812.9410</option>
                                <option value="19.5">Vehicle and other tracking services | Code: 9812.9500</option>
                                <option value="19.5">Burglar and security alarm services | Code: 9812.9600</option>

                                <option value="0">Services provided or rendered by hotels, motels, boatels, resorts, guesthouses, farmhouses, restaurants, caterers, clubs, marriage halls, lawns, mandap, pandal, shamiana, messes and hostels | Code: 98.01</option>
                                
                                <option value="5">(without input tax adjustment) Services provided or rendered by hotels, motels, boatels, resorts, guesthouses and farmhouses | Code: 9801.1000</option>
                                <option value="15">Services provided or rendered by hotels, motels, boatels, resorts, guesthouses and farmhouses | Code: 9801.1000</option>
                                // add  done
                                <option value="4">Services provided or rendered by restaurants including café, coffee houses, food huts, ice-cream shops and eateries. | Code: 9801.2000 </option>
                                <option value="2">2% Services provided or rendered by restaurants including café, coffee houses, food huts, ice-cream shops and eateries. | Code: 9801.2000 </option>
                                <option value="108">(per month 15000) Services provided or rendered by restaurants including café, coffee houses, food huts, ice-cream shops and eateries. | Code: 9801.2000 </option>
                                <option value="107">(per month 20000) Services provided or rendered by restaurants including café, coffee houses, food huts, ice-cream shops and eateries. | Code: 9801.2000 </option>


                                <option value="15">Services provided or rendered by caterers, suppliers of food and drinks | Code: 9801.3000</option>
                                <option value="15">Services provided or rendered by clubs | Code: 9801.4000</option>
                                <option value="15">Services provided or rendered by marriage halls, lawns, mandap, pandal and shamiana including floral and decoration, etc. | Code: 9801.5000</option>

                                <option value="15">Services provided or rendered by messes and hostels | Code: 9801.6000</option>
                                <option value="15">Ancillary services provided or rendered relating thereto "Tariff Heading 98.01" | Code: 9801.7000</option>
                                <option value="15">Advertisement on T.V. | Code: 9802.1000</option>
                                <option value="15">Advertisement on radio | Code: 9802.2000</option>
                                <option value="15">Advertisement on closed circuit T.V. | Code: 9802.3000</option>
                                <option value="15">Advertisement in newspapers and periodicals including magazines, pamphlets, banners, etc. [Excluding - where payment for such advertisement is made from the Provincial Consolidated Fund] | Code: 9802.4000</option>

                                <option value="15">Advertisement on cable T.V. network | Code: 9802.5000</option>
                                <option value="15">Advertisement on poles, walls, buildings and vehicles, etc. | Code: 9802.6000</option>
                                <option value="15">Advertisement on billboards, signboards, digital boards, hoardings, etc. | Code: 9802.7000</option>
                                <option value="15">Sale of space for advertisement services | Code: 9802.8000</option>
                                <option value="15">Advertisement on websites or internet or cell phones | Code: 9802.9000</option>
                                <option value="15">Travelling of passengers by road, whether in, from or to Balochistan | Code: 9803.1000</option>
                                <option value="15">Travelling of passengers by road embarking for international journey from Balochistan | Code: 9803.2000</option>
                                <option value="15">Chartered flight services originating from any airfield in Balochistan | Code: 9803.3000</option>
                                <option value="15">Flyover of aircraft across the territorial jurisdiction of Balochistan without being to land or to land for non-traffic purpose like emergency as per the Civil Aviation agreement with the countries | Code: 9803.4000</option>
                                <option value="15">Intercity transportation or carriage of goods by road or through pipeline or conduit | Code: 9804.1000</option>
                                <option value="15">International transportation or carriage of goods by road originating from Balochistan | Code: 9804.2000</option>
                                <option value="15">Shipping agents | Code: 9805.1000</option>
                                <option value="15">Stevedores | Code: 9805.2000</option>
                                <option value="15">Ship management services [including pilotage and beaching] | Code: 9805.2100</option>
                                <option value="15">Freight forwarding agents | Code: 9805.3000</option>
                                <option value="15">Customs Agents | Code: 9805.4000</option>

                                <option value="6">Travel agents | Code: 9805.5000</option>
                                <option value="6">Tour operators | Code: 9805.5100</option>
                                <option value="6">Hajj operators | Code: 9805.5200</option>

                                <option value="15">Recruiting agents | Code: 9805.6000</option>
                                <option value="15">Advertising agents | Code: 9805.7000</option>
                                <option value="15">Ship chandlers | Code: 9805.8000</option>
                                <option value="15">Share transfer agents | Code: 9805.9000</option>
                                <option value="15">Sponsorship services | Code: 9805.9100</option>
                                <option value="15">Business support services | Code: 9805.9200</option>
                                <option value="15">Insurance agents | Code: 9805.9300</option>

                                <option value="6">Real estate agents | Code: 9805.9400</option>
                                <option value="0">Services provided or rendered in the matters of sale and purchase or hire of movable or immovable goods or property | Code: 98.06</option>

                                <option value="15">Sale and purchase or hire of immovable property | Code: 9806.1000</option>
                                <option value="6">Property dealers | Code: 9806.2000</option>
                                <option value="15">Renting of immovable property | Code: 9806.3000</option>
                                <option value="15">Car or automobile dealers | Code: 9806.4000</option>
                                <option value="15">Dealers of second hand goods other than car or automobile | Code: 9806.5000</option>
                                <option value="15">Supply of movable property by way of lease, license or similar arrangements | Code: 9806.6000</option>

                                <option value="15">Services provided or rendered by builders or developers for (a) Development of purchased or leased land for conversion into residential or commercial plots, (b) Construction of residential or commercial units | Code: 9807.0000</option>
                                <option value="15">Courier services including express cargo and logistic services | Code: 9808.0000</option>
                                <option value="15">Services provided or rendered by persons engaged in contractual execution of work or furnishing supplies | Code: 9809.0000</option>

                                <option value="6">Services provided or rendered for personal care by beauty parlors, beauty clinics, slimming clinics, salons, manicure and pedicure centers | Code: 9810.0000</option>
                                <option value="6">Services provided or rendered by laundries and dry cleaners | Code: 9811.0000</option>

                                <option value="0">Services provided or rendered by financial institutions including insurance companies, cooperative financing societies, leasing companies, modarabas, musharikas, ijarahs, foreign exchange companies, banking and non-banking financial companies and other persons dealing in any such services | Code: 98.13</option>

                                <option value="15">Services provided or rendered in respect of insurance to a policy holder by an insurer, including a reinsurer | Code: 9813.1000</option>
                                <option value="15">Goods insurance | Code: 9813.1100</option>
                                <option value="15">Fire insurance | Code: 9813.1200</option>
                                <option value="15">Theft insurance | Code: 9813.1300</option>
                                <option value="15">Marine insurance | Code: 9813.1400</option>
                                <option value="15">Life insurance | Code: 9813.1500</option>
                                <option value="15">Health insurance | Code: 9813.1600</option>
                                <option value="15">Crop insurance | Code: 9813.1700</option>
                                <option value="15">Cooperative financing societies | Code: 9813.2000</option>
                                <option value="15">Services provided or rendered in respect of leasing | Code: 9813.3000</option>
                                <option value="15">Financial leasing | Code: 9813.3100</option>
                                <option value="15">Hire purchase leasing | Code: 9813.3200</option>
                                <option value="15">Operating leasing including commodity and equipment leasing, etc. | Code: 9813.3300</option>

                                <option value="15">Services provided or rendered in respect of modaraba, musharika and ijarahs financing | Code: 9813.3900</option>
                                <option value="15">Services provided or rendered by banking companies in relation to: | Code: 9813.4000</option>
                                <option value="15">Guarantee | Code: 9813.4100</option>
                                <option value="15">Brokerage | Code: 9813.4200</option>
                                <option value="15">Letter of credit including advance, sight or usance L/C for import and export | Code: 9813.4300</option>
                                <option value="15">Issuance of pay order and demand draft | Code: 9813.4400</option>
                                <option value="15">Bill of exchange | Code: 9813.4500</option>
                                <option value="15">Transfer of money or remittance including telegraphic transfer, mail transfer and electronic transfer both domestic and foreign | Code: 9813.4600</option>
                                <option value="15">Bank guarantee | Code: 9813.4700</option>
                                <option value="15">Bill collection (clean or documentary) and bill discounting commission | Code: 9813.4800</option>
                                <option value="15">Safe deposit lockers | Code: 9813.4900</option>
                                <option value="15">Safe vaults | Code: 9813.4910</option>
                                <option value="15">Advances and loans | Code: 9813.4920</option>
                                <option value="15">Other service charges as per SOBC including CIB reports, credit reports, standing instructions, training charges, security movement charges, annual subscription, POS local/ international, call centers, sale /purchase of securities (Bonds/ Shares / Debentures/ NIT etc.), investment banking, dispatch/ communication, capital market, vostro account charges, forward contracts, etc. | Code: 9813.4930</option>
                                <option value="15">Issuance, processing and operation of credit and debit cards | Code: 9813.5000</option>
                                <option value="15">Commission and brokerage of foreign exchange dealings | Code: 9813.6000</option>
                                <option value="15">Automated Teller Machine operations, maintenance and management | Code: 9813.7000</option>
                                <option value="15">Service provided as banker to an issue | Code: 9813.8000</option>
                                <option value="15">Foreign exchange companies | Code: 9813.9000</option>
                                <option value="15">Services provided or rendered by non-banking finance companies or institutions | Code: 9813.9100</option>

                                <option value="0">Services provided or rendered by architects, town planners, contractors, property developers or promoters, landscape designers and interior decorators | Code: 98.14</option>
                                <option value="15">Architects or town planners | Code: 9814.1000</option>
                                // add  2 done

                                <option value="4"> Contractor of building (including water supply, gas supply and sanitary works), roads and bridges, electrical and mechanical works (including air conditioning), horticultural works, multi-discipline works (including turn-key projects) and similar other works. | Code: 9814.2000</option>
                                <option value="105">(from july 1 2023) Contractor of building (including water supply, gas supply and sanitary works), roads and bridges, electrical and mechanical works (including air conditioning), horticultural works, multi-discipline works (including turn-key projects) and similar other works. | Code: 9814.2000</option>
                                <option value="105">(per square yard) Contractor of building (including water supply, gas supply and sanitary works), roads and bridges, electrical and mechanical works (including air conditioning), horticultural works, multi-discipline works (including turn-key projects) and similar other works. | Code: 9814.2000</option>
                                <option value="106">(per square feet) Contractor of building (including water supply, gas supply and sanitary works), roads and bridges, electrical and mechanical works (including air conditioning), horticultural works, multi-discipline works (including turn-key projects) and similar other works. | Code: 9814.2000</option>


                                <option value="105">(per square yard) Property developers or promoters. | Code: 9814.3000</option>
                                <option value="106">(per square feet) Property developers or promoters. | Code: 9814.3000</option>


                                <option value="15">Landscape designers | Code: 9814.4000</option>
                                <option value="15">Interior decorators | Code: 9814.5000</option>
                                <option value="0">Services provided or rendered by professionals and consultants, etc. | Code: 98.15</option>
                                // add done
                                <option value="103">Medical practitioners and consultants. | Code: 9815.1000 </option>
                                <option value="2">Medical practitioners and consultants. 2% | Code: 9815.1000 </option>

                                <option value="103">Legal practitioners and consultants. | Code: 9815.2000 </option>
                                <option value="2">Legal practitioners and consultants. 2% | Code: 9815.2000 </option>



                                <option value="6">Accountants and auditors | Code: 9815.3000</option>
                                <option value="6">Management consultants [Excluding - Where the services are rendered and funded under an agreement of foreign grant-in-aid or interest free loan] | Code: 9815.4000</option>
                                <option value="6">Technical, scientific and engineering consultants [Excluding - Where the services are rendered and funded under an agreement of foreign grant-in-aid or interest free loan] | Code: 9815.5000</option>

                                <option value="15">Software or IT based system developers and consultants | Code: 9815.6000</option>
                                <option value="6">Tax practitioners and consultants [Excluding - Where the services are rendered and funded under an agreement of foreign grant-in-aid or interest free loan] | Code: 9815.7000</option>
                                <option value="6">Corporate law practitioners and consultants [Excluding - Where the services are rendered and funded under an agreement of foreign grant-in-aid or interest free loan] | Code: 9815.8000</option>

                                <option value="15">Human resource and personal development consultants | Code: 9815.9000</option>
                                // add done
                                <option value="103">Healthcare consultants. | Code: 9815.9100 </option>
                                <option value="103">Healthcare consultants. 2% | Code: 9815.9100 </option>



                                <option value="0">Services provided or rendered in respect of manufacturing or processing for others on toll basis or job basis [exempt from Sales Tax on services] | Code: 9816.0000</option>
                                <option value="0">Services provided or rendered by laboratories and medical diagnostic centers including X-Rays, CT Scan, M.R. Imaging, Ultrasound, etc. | Code: 9817.0000</option>

                                <option value="2">Medical diagnosing of patients including X-Rays, CT Scan, M.R. Imaging, Ultrasound, etc. [2% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.1000</option>
                                <option value="2">Pathological laboratories [2% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.2000</option>
                                <option value="2">Radiological laboratories [2% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.3000</option>
                                <option value="4">Scientific laboratories [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.4000</option>
                                <option value="4">Chemical laboratories [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.5000</option>
                                <option value="4">Mechanical laboratories [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.6000</option>
                                <option value="4">Electrical or electronic laboratories [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9817.7000</option>
                                
                                // add done
                                <option value="104">Geological laboratories. | Code: 9817.8000 </option>
                                <option value="6">Geological laboratories. 6% | Code: 9817.8000 </option>


                                <option value="0">Services provided or rendered by specialized agencies | Code: 98.18</option>
                                <option value="15">Security agency | Code: 9818.1000</option>
                                <option value="15">Credit rating agency | Code: 9818.2000</option>
                                <option value="15">Market research agency | Code: 9818.3000</option>
                                <option value="15">Opinion poll agency | Code: 9818.4000</option>

                                <option value="0">Services provided or rendered by specified persons or businesses | Code: 98.19</option>
                                <option value="4">Stockbrokers, futures brokers and commodity brokers [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.1000</option>
                                <option value="4">Underwriters [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.1100</option>
                                <option value="4">Indenters [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.1200</option>
                                <option value="4">Commission agents [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.1300</option>
                                <option value="4">Packers and movers [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.1400</option>

                                <option value="15">Foreign exchange companies, forex dealers or money changers | Code: 9819.2000</option>
                                <option value="2">Rent-a-car or automobile rental service | Code: 9819.3000</option>
                                <option value="4">Cab aggregator [2% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.3100</option>
                                <option value="15">Prize bond dealers | Code: 9819.4000</option>
                                <option value="4">Surveyors [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.5000</option>
                                <option value="4">Designers including fashion designers [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.6000</option>

                                <option value="4">Outdoor photographers and videographers [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.7000</option>
                                <option value="4">Public relation services [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.8000</option>
                                <option value="2">Cable TV operators [2% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.8100</option>
                                <option value="4">TV and radio production services [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.8200</option>
                                <option value="4">Video tape production services [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.8300</option>
                                <option value="4">Sound record services [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.8400</option>
                                <option value="4">Technical testing and analysis services [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.8500</option>
                                <option value="15">Services provided or rendered by a registrar to an issue, depository and transfer of shares | Code: 9819.8600</option>
                                <option value="15">Auctioneers | Code: 9819.9000</option>
                                
                                <option value="4">Copy right services [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.9100</option>
                                <option value="4">Art painters [4% of the gross amount of service provided without input tax credit or adjustment.] | Code: 9819.9200</option>
                                <option value="15">Services provided or rendered by port operators and port terminal operators | Code: 9819.9300</option>
                                <option value="15">Services provided or rendered by airport operators and airport terminal operators | Code: 9819.9400</option>
                                <option value="15">Services provided or rendered by airport service providers and airport ground service providers | Code: 9819.9500</option>
                                <option value="15">Services provided or rendered by specialized workshops or undertakings | Code: 98.20</option>
                                <option value="15">Auto-workshops including motor mechanic shops, air conditioning fitting and cleaning services | Code: 9820.1000</option>
                                <option value="15">Workshops for industrial machinery construction and earth moving machinery or other special purpose machinery etc. | Code: 9820.2000</option>
                                <option value="15">Workshops for electric or electronic equipments or appliances including computer hardware | Code: 9820.3000</option>
                                <option value="15">Car or automobile washing or similar service stations | Code: 9820.4000</option>
                                <option value="0">Services provided or rendered in specified fields | Code: 98.21</option>
                                <option value="15">Healthcare center, gyms or physical fitness centers etc. | Code: 9821.1000</option>
                                
                                <option value="15">Services provided or rendered for specified purposes | Code: 98.22</option>
                                <option value="15">Fumigation services | Code: 9822.1000</option>
                                <option value="15">Maintenance or cleaning services | Code: 9822.2000</option>
                                <option value="15">Waste collection, transportation, processing and management services | Code: 9822.2100</option>
                                <option value="15">Janitorial services | Code: 9822.3000</option>
                                <option value="15">Dredging or de-silting services | Code: 9822.4000</option>
                                <option value="15">Franchise services, including royalty, technical or other licensing services | Code: 9823.0000</option>

                                // add done
                                <option value="15">(From july 1 2023) Construction services.[Excluding. - Where the construction work is funded under an agreement of foreign grant-in- aid or interest free loan or involves construct of consular buildings.</option>
                                <option value="4">Construction services.[Excluding. - Where the construction work is funded under an agreement of foreign grant-in- aid or interest free loan or involves construct of consular buildings.</option>


                                <option value="15">Management services, including fund and asset management services | Code: 9825.0000</option>
                                <option value="15">Technical services | Code: 9826.0000</option>
                                <option value="15">Exhibition or convention services | Code: 9827.0000</option>
                                <option value="15">Public bonded warehouse services | Code: 9828.0000</option>

                                <option value="15">Program producers and production houses | Code: 9829.0000</option>
                                <option value="15">Human resource and personal development services | Code: 9830.0000</option>
                                <option value="15">Race clubs:
                                    a) Services of entry/admissions Rs.200 per entry ticket or entry pass of a person visiting the race events.
                                    b) Other services. | Code: 9831.0000</option>
                                <option value="15">Labour and manpower supply services | Code: 9832.0000</option>
                                <option value="15">Film and drama studios including mobile stage shows or cinemas | Code: 9833.0000</option>
                                <option value="15">Brokerage (other than stocks) and indenting services | Code: 9834.0000</option>
                                <option value="15">Call centers | Code: 9835.0000</option>
                                <option value="15">Internet café | Code: 9836.0000</option>
                                <option value="15">Ready mix concrete services | Code: 9837.0000</option>
                                <option value="15">Intellectual property services | Code: 9838.0000</option>
                                <option value="15">Erection, commissioning and installation services | Code: 9839.0000</option>
                                <option value="15">Electric power transmission or distribution services | Code: 9840.0000</option>
                                <option value="15">Evaluation services including competency and eligibility testing services | Code: 9841.0000</option>
                                <option value="15">Cosmetic, plastic surgery and transplant services | Code: 9842.0000</option>
                                <option value="15">Actuarial services | Code: 9843.0000</option>
                                <option value="15">Car parking services | Code: 9844.0000</option>
                                <option value="15">Supply chain management or distribution (including delivery) services | Code: 9845.0000</option>
                                <option value="15">Notary public and stamp vending services | Code: 9846.0000</option>
                                // add done
                                <option value="103">CMT stitching services. | Code: 9847.0000</option>
                                <option value="2">CMT stitching services. 2% | Code: 9847.0000</option>


                                <option value="15">Repair and maintenance services [Excluding. – Where such service is rendered to persons involved in or having a core business activity of generating power through wind or solar energy only.] | Code: 9848.0000</option>
                                <option value="15">Forward contract services | Code: 9849.0000</option>
                                <option value="15">Packaging and handling services | Code: 9850.0000</option>
                                <option value="15">Toll tax and octroi services | Code: 9851.0000</option>
                                <option value="15">Broadcasting services | Code: 9852.0000</option>
                                <option value="15">Ride hailing services | Code: 9853.0000</option>
                                // add done
                                <option value="103">Tuition and coaching centers. | Code: 9854.0000</option>

                                <option value="15">Vocational centers | Code: 9855.0000</option>
                                <option value="15">Training services | Code: 9856.0000</option>
                                <option value="15">Entertainment services | Code: 9857.0000</option>
                                <option value="15">Amusement parks including theme and water parks | Code: 9858.0000</option>
                                <option value="15">Depot for storage including cold storage services | Code: 9859.0000</option>
                                <option value="15">Valuation in respect of tangible or noncurrent assets | Code: 9860.0000</option>
                                <option value="15">Event management services including services by event photographers, event videographers and the persons providing services related to such event management | Code: 9861.0000</option>
                                <option value="15">Technical inspection and certification services, including quality control certification services and ISO certifications | Code: 9862.0000</option>
                                <option value="15">Visa processing services, including advisory or consultancy services for migration or visa application filling services | Code: 9863.0000</option>
                                <option value="15">Debt collection services and other debt recovery services provided or rendered by debt collection agencies or recovery agencies or other persons | Code: 9864.0000</option>
                                <option value="15">Data processing and provision of information, service of engineers, handling and storage of goods | Code: 9865.0000</option>
                                <option value="15">Services provided or rendered in respect of survey and exploration of minerals, oil and gas including drilling, refining and related services | Code: 9866.0000</option>
                                <option value="15">Services provided or rendered in respect of snorkeling, scuba, rafting, surfing and water diving, etc. | Code: 9867.0000</option>

                                <option value="15">Information and technology based services including software development, software customization, software maintenance, system support, system assembly, system integration, system designing and architecture, system analysis, system development, system operation, system maintenance, system up-gradation and modification, data warehousing or management, data entry operations, data migration or transfer, system security or protection, web designing, web development, web hosting, network designing, services relating to enterprise resource or management planning (including marketing of products), development and sale of smart phone applications or games, graphics designing, medical transcription, remote monitoring, telemedicine, insurance claim processing, online retrieval and database access or retrieval service | Code: 9868.0000</option>
                                <option value="15">Online marketplace services | Code: 9869.0000</option>
                                <option value="15">Site preparation and clearance, excavation and earth moving and demolition services | Code: 9870.0000</option>





                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option4" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property4" name="Property4">
                                // add done
                                <option value="15">Services provided or rendered by hotels, motels, guest houses, farmhouses, marriage halls, lawns, clubs and caterers. Services provided or rendered by restaurants including cafes, food (including ice-cream) parlors, coffee house, coffee shops, deras, food huts, eateries, resorts and similar cooked, prepared or ready-to-eat food service outlets etc. | Tariff Heading: 98.01</option>
                                <option value="5">(payment Through debit or credit cards) Services provided or rendered by hotels, motels, guest houses, farmhouses, marriage halls, lawns, clubs and caterers. Services provided or rendered by restaurants including cafes, food (including ice-cream) parlors, coffee house, coffee shops, deras, food huts, eateries, resorts and similar cooked, prepared or ready-to-eat food service outlets etc. | Tariff Heading: 98.01</option>


                                <option value="15">Advertisement on television and radio, excluding advertisements– (a) sponsored by an agency of the Federal or Provincial Government for health education | Code: 9802.1000 and 9802.2000</option>
                                <option value="0">Advertisement on television and radio, sponsored by an agency of the Federal or Provincial Government for health education | Code: 9802.1000 and 9802.2000</option>
                                <option value="0">Advertisement on television and radio, sponsored by the Population Welfare Division relating to educational promotion campaign | Code: 9802.1000 and 9802.2000</option>
                                <option value="0">Advertisement on television and radio, financed out of funds provided by a Government under grant-in-aid agreement | Code: 9802.1000 and 9802.2000</option>
                                <option value="0">Advertisement on television and radio, conveying public service messages, if telecast on television by the World Wide Fund for Nature (WWF) or United Nations Children’s Fund (UNICEF) | Code: 9802.1000 and 9802.2000</option>

                                <option value="15">Services provided by stevedores | Code: 9805.2000</option>
                                <option value="15">Services provided by customs agents | Code: 9805.4000</option>
                                <option value="15">Services provided by ship chandlers | Code: 9805.8000</option>
                                <option value="15">Courier services provided by courier companies | Code: 9808.0000</option>
                                <option value="15">Cargo services by road provided by courier companies | Code: 9804.9000</option>

                                <option value="15">Construction services | Code: 9824.0000</option>
                                <option value="15">Construction services | Code: 9814.2000</option>
                                <option value="0">Excluding: construction projects (industrial and commercial) of the value not exceeding Rs. 50 million per annum.</option>
                                <option value="0">Excluding: cases where sales tax is otherwise paid as property developers or promoters.</option>
                                <option value="0">Excluding: Government civil works including Cantonment Boards.</option>
                                <option value="0">Excluding: construction of industrial zones, consular buildings and other organizations exempt from income tax.</option>
                                <option value="0">Excluding: construction work under international tenders against foreign grants-in-aid.</option>

                                <option value="15">Construction services | Code: 9824.0000</option>
                                <option value="15">Construction services | Code: 9814.2000</option>
                                <option value="0">Excluding: construction projects (industrial and commercial) of the value not exceeding Rs. 50 million per annum.</option>
                                <option value="0">Excluding: cases where sales tax is otherwise paid as property developers or promoters.</option>
                                <option value="0">Excluding: Government civil works including Cantonment Boards.</option>
                                <option value="0">Excluding: construction of industrial zones, consular buildings and other organizations exempt from income tax.</option>
                                <option value="0">Excluding: construction work under international tenders against foreign grants-in-aid.</option>
                                <option value="0">Excluding: residential construction projects where the covered area does not exceed 10,000 square feet for houses and 20,000 square feet for apartments.</option>

                                <option value="100">Services provided by property developers and promoters (including allied services) excluding the actual purchase value or documented cost of land | Code: 9807.0000</option>
                                <option value="100">Services provided by property developers and promoters (including allied services) excluding the actual purchase value or documented cost of land | Code: respective sub-headings of heading 98.14</option>
                                <option value="50">Services provided by property developers and promoters (including allied services) excluding the actual purchase value or documented cost of land | Rs.100 per square yard for land development</option>
                                <option value="50">Services provided by property developers and promoters (including allied services) excluding the actual purchase value or documented cost of land | Rs.50 per square feet for building construction</option>
                                <option value="15">Services provided by persons engaged in contractual execution of work | Code: 9809</option>
                                <option value="0">Excluding: annual total value of the contractual works or supplies does not exceed Rs.50 million.</option>
                                <option value="0">Excluding: the contract involving printing or supplies of books.</option>
                                // add done
                                <option value="5">Services provided by freight forwarding agents, and packers and movers. | Tariff Heading: 9805.3000</option>
                                <option value="109">(per bill) Services provided by freight forwarding agents, and packers and movers. | Tariff Heading: 9805.3000</option>


                                <option value="15">Services provided for personal care by beauty parlours, clinics and slimming clinics, body massage centres, pedicure centres; including cosmetic and plastic surgery by such parlours/clinics | Code: 9810.0000</option>
                                <option value="15">Services provided for personal care by beauty parlours, clinics and slimming clinics, body massage centres, pedicure centres; including cosmetic and plastic surgery by such parlours/clinics | Code: 9821.4000</option>
                                <option value="15">Services provided for personal care by beauty parlours, clinics and slimming clinics, body massage centres, pedicure centres; including cosmetic and plastic surgery by such parlours/clinics | Code: 9821.5000</option>
                                <option value="0">Excluding: annual turnover does not exceed Rs.3.6 million.</option>
                                <option value="0">Excluding: the facility of air-conditioning is not installed or available in the premises.</option>
                                <option value="15">Management consultancy services | Code: 9815.4000</option>
                                <option value="15">Management consultancy services | Code: 9819.9300</option>
                                <option value="15">Services provided by freight forwarding agents, and packers and movers | Code: 9805.3000</option>
                                <option value="15">Services provided by freight forwarding agents, and packers and movers | Code: 9819.1400</option>

                                <option value="15">IT services and IT-enabled services | Code: Respective headings | Rate: Fifteen percent</option>
                                <option value="0">Explanation: For the purpose of this entry:</option>
                                <option value="0">(a) “IT services” include but are not limited to software development, software maintenance, system integration, web design, web development, web hosting and network design.</option>
                                <option value="0">(b) “IT-enabled services” include but are not limited to inbound or outbound call centres, medical transcription, remote monitoring, graphics design, accounting services, human resources (HR) services, telemedicine centres, data entry operations, cloud computing services, data storage services, locally produced television programs and insurance claims processing.</option>

                                <option value="15">Services provided by technical, scientific and engineering consultants | Code: 9815.5 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by other consultants including but not limited to human resource and personnel development services; market research services and credit rating services | Code: 9815.9000, 9818.3000, 9818.2000 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by tour operators and travel agents including all their allied services or facilities (other than Hajj and Umrah) | Code: 9805.5100, 9805.5000, 9803.9000 | Rate: Fifteen percent</option>

                                <option value="15">Manpower recruitment agents including labour and manpower supplies | Code: 9805.6 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by security agencies | Code: 9818.1 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by advertising agents | Code: 9805.7 | Rate: Fifteen percent</option>

                                <option value="15">Share transfer or depository agents including services provided through manual or electronic book-entry system used to record and maintain securities and to register the transfer of shares, securities and derivatives | Code: 9805.9 | Rate: Fifteen percent</option>
                                <option value="15">Business support services | Code: 9805.92 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by fashion designers, whether relating to textile, leather, jewellery or other product regimes, including allied services, marketing, packing, delivery and display, etc. | Code: 9819.6 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by architects, town planners and interior decorators | Code: 9814.1000, 9814.9000 | Rate: Fifteen percent</option>
                                <option value="15">Services provided in respect of rent a car | Code: 9819.3 | Rate: Fifteen percent</option>

                                <option value="15">Services provided by specialized workshops or undertakings (auto-workshops; workshops for industrial machinery, construction and earth-moving machinery or other special purpose machinery etc; workshops for electric or electronic equipment or appliances etc. including computer hardware; car washing or similar service stations and other workshops) | Code: 98.2 | Rate: Fifteen percent</option>
                                <option value="15">Services provided for purposes including fumigation services, maintenance and repair (including building and equipment maintenance and repair including after-sale services) or cleaning services, janitorial services, dredging or de-silting services and other similar services etc. | Code: 98.22 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by underwriter, indenters, commission agents including brokers (other than stock) and auctioneers | Code: 9819.1100, 9819.1200, 9819.1300 | Rate: Fifteen percent</option>

                                <option value="15">Services provided by laboratories other than services relating to pathological or diagnostic tests for patients | Code: 98.17 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by health clubs, gyms, physical fitness centres, indoor sports and games centres and body or sauna massage centres | Code: 9821.1000, 9821.2000, 9821.4000 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by laundries and dry cleaners | Code: 9811 | Rate: Fifteen percent</option>
                                <option value="15">Services provided by cable TV operators | Code: 9819.9 | Rate: Fifteen percent</option>
                                <option value="15">Technical analysis and testing services | Code: 9819.94 | Rate: Fifteen percent</option>

                                <option value="15">Services provided by TV or radio program producers or production houses | Rate: Fifteen percent</option>
                                <option value="15">Transportation through pipeline and conduit services | Rate: Fifteen percent</option>
                                <option value="15">Fund and asset (including investment) management services | Rate: Fifteen percent</option>
                                <option value="15">Services provided by inland port operators (including airports and dry ports) and allied services provided at ports and services provided by terminal operators including services in respect of public bonded warehouses, excluding the amounts received by way of fee under any law or by-law | Rate: Fifteen percent</option>
                                <option value="15">Technical inspection and certification services and quality control (standards’ certification) services | Rate: Fifteen percent</option>
                                <option value="15">Erection, commissioning and installation services | Rate: Fifteen percent</option>
                                <option value="15">Event management services | Rate: Fifteen percent</option>

                                <option value="15">Valuation services; competency and eligibility testing services excluding education testing services provided or rendered under a bilateral or multilateral agreement signed by the Government of Pakistan | Rate: Fifteen percent</option>
                                <option value="15">Exhibition or convention services | Rate: Fifteen percent</option>
                                <option value="15">Services provided in respect of mining of minerals, oil & gas including related and allied activities | Rate: Fifteen percent</option>
                                <option value="15">Services provided by property dealers and realtors | Rate: Fifteen percent</option>
                                <option value="15">Call centres | Rate: Fifteen percent</option>
                                <option value="15">Services provided by car/ automobile dealers | Rate: Fifteen percent</option>
                                <option value="15">Advertisement on hoarding boards, pole signs and signboards, and websites or internet | Rate: Fifteen percent</option>
                                <option value="15">Services provided by landscape designers | Rate: Fifteen percent</option>
                                <option value="15">Sponsorship services | Rate: Fifteen percent</option>

                                <option value="15">Services provided or rendered by legal practitioners and consultants | Rate: Fifteen percent</option>
                                <option value="15">Services provided by accountants and auditors | Rate: Fifteen percent</option>
                                <option value="15">Service provided or rendered by Stockbrokers, future brokers and commodity brokers, money exchanger, surveyors, outdoor photographers, event photographers, videographers, art painters, auctioneers (excluding value of goods) and registrar to an issue | Rate: Fifteen percent</option>

                                <option value="15">Services provided by race clubs: Entry/ admission and other services | Rate: Fifteen percent</option>
                                <option value="15">Services provided or rendered by corporate law consultants | Rate: Fifteen percent</option>
                                <option value="15">Visa processing services, including advisory or consultancy services for migration or visa application filing services | Rate: Fifteen percent</option>
                                <option value="15">Debt collection services and other debt recovery services | Rate: Fifteen percent</option>
                                <option value="15">Supply chain management or distribution (including delivery) services | Rate: Fifteen percent</option>
                                <option value="15">Services provided or rendered by persons engaged in inter-city transportation or carriage of goods by road or through pipeline or conduit | Rate: Fifteen percent</option>
                                <option value="15">Ready mix concrete services | Rate: Fifteen percent</option>
                                <option value="15">Public relations services | Rate: Fifteen percent</option>

                                <option value="15">Training or coaching services other than education services | Rate: Fifteen percent</option>
                                <option value="15">Cleaning services including janitorial services, collection of waste and processing of domestic waste | Tariff Headings: 9822.2000, 9822.3000 and 9822.9000 | Rate: Fifteen percent</option>
                                <option value="15">Electric Power Transmission Services | Rate: Fifteen percent</option>

                                <option value="0">Construction services, excluding:
                                    <ul>
                                      <li>Construction projects (industrial and commercial) of the value (excluding actual and documented cost of land) not exceeding Rs.50 million per annum;</li>
                                      <li>The cases where sales tax is otherwise paid as property developers or promoters;</li>
                                      <li>Government civil works including cantonment boards;</li>
                                      <li>Construction of industrial zones, consular building and other organizations exempt from income tax; and</li>
                                      <li>Residential construction projects where the covered area does not exceed 10,000 square feet for houses and 20,000 square feet for apartments.</li>
                                    </ul>
                                    Tariff Headings: 9814.2000 and 9824.0000 | Rate: Zero per cent subject to the condition that no input tax adjustment or refund shall be admissible
                                  </option>

                                <option value="5">Services provided for personal care by beauty parlours, clinics and slimming clinics, body massage centers, pedicure centers, including cosmetic and plastic surgery by such parlours/clinics, but excluding cases where:
                                    <ul>
                                      <li>Annual turnover does not exceed Rs.3.6 million; or</li>
                                      <li>The facility of air-conditioning is not installed or available in the premises.</li>
                                    </ul>
                                    Tariff Headings: 9810.0000, 9821.4000, and 9821.5000 | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.
                                </option>

                                <option value="5">Services provided by tour operators and travel agents including all their allied services or facilities (other than Hajj and Umrah). Tariff Headings: 9803.9000, 9805.5000, and 9805.5100 | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="5">Services provided by specialized workshops or undertakings (auto-workshops; workshops for industrial machinery, construction and earth-moving machinery or other special purpose machinery etc; workshops for electric or electronic equipment or appliances etc. Including computer hardware; car washing or similar service stations and other workshops). Tariff Heading: 98.2 | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="5">Services provided by health clubs, gyms, physical fitness centers, indoor sports and games centers and body or sauna massage centers. Tariff Headings: 9821.1000, 9821.2000, and 9821.4000 | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="5">Services provided by laundries and dry cleaners. Tariff Heading: 9811 | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="0">Services provided by property dealers and realtors. Tariff Heading: Respective headings | Rate: Zero per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="5">Services provided by car / automobile dealers. Tariff Heading: Respective headings | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="5">Services provided or rendered by marriage halls and lawns, by whatever name called, including “pandal” and “shamiana” services and caterers. Tariff Heading: Respective headings | Rate: Five per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="5">Services provided by software or IT-based system development consultants. Tariff Heading: 9815.6 | Rate: Five percent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                <option value="0">Services provided by property developers and promoters (including allied services) relating to low-cost housing schemes sponsored or approved by Naya Pakistan Housing and Development Authority or under Government’s Ehsaas programme. Tariff Heading: 9807 and respective sub-headings of heading 98.14 | Rate: Zero per cent subject to the condition that no input tax adjustment or refund shall be admissible.</option>

                                  



                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option5" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property5" name="Property5">
                                <option value="15">--- </option>

                            </select>
                        </div>
                    </div>
                </div>

              

                <div class="result mt-3" style="display: none;">
                    <h5>Result:</h5>
                    <p id="alert"></p>
                    <p id="taxAmount"></p>
                </div>
            </div>

        </div>

        <br>
        <div class="col-12 grid-margin">
            <button type="button" id="calculate" class="btn btn-primary mr-2">Calculate</button>
        </div>



    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
        $(document).ready(function() {
            $('#calculate').click(function() {
                var totalAmount = parseFloat($('#TotalAmount').val());
                var taxFilerStatus = $('#tax').val();
                var commissionPercentage = 0;

                if (taxFilerStatus === 'Panjab') {
                    commissionPercentage = parseFloat($('#Property1').val());
                } else if (taxFilerStatus === 'Sindh') {
                    commissionPercentage = parseFloat($('#Property2').val());
                }
                else if (taxFilerStatus === 'Balochistan') {
                    commissionPercentage = parseFloat($('#Property3').val());
                }
                else if (taxFilerStatus === 'Capital') {
                    commissionPercentage = parseFloat($('#Property4').val());
                }

                if(commissionPercentage == '101'){
                    var commissionAmount = (totalAmount * 100);
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#alert').text('In Total Amount Type square yard total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if(commissionPercentage == '102'){
                    var commissionAmount = (totalAmount * 50);
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#alert').text('In Total Amount Type square yard total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if(commissionPercentage == '106'){
                    var commissionAmount = (totalAmount * 50);
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#alert').text('In Total Amount Type square feet total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if(commissionPercentage == '105'){
                    var commissionAmount = (totalAmount * 60);
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#alert').text('In Total Amount Type square yard total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if(commissionPercentage == '103'){
                    var commissionAmount = 3000;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#taxAmount').text('Monthly Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if(commissionPercentage == '104'){
                    var commissionAmount = 4000;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#taxAmount').text('Monthly Tax: ' + totalTaxableAmount.toFixed(2));
                    $('.result').show();
                }

                else if(commissionPercentage == '107'){
                    var commissionAmount = 20000;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#alert').text('In Total Amount Type square yard total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if(commissionPercentage == '108'){
                    var commissionAmount = 15000;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#alert').text('In Total Amount Type square yard total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }
                else if(commissionPercentage == '109'){
                    var commissionAmount = 1000;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    // $('#alert').text('In Total Amount Type square yard total and press calculate button again for correct results');
                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));

                    $('.result').show();

                }

                else if (!isNaN(totalAmount) && !isNaN(commissionPercentage)) {
                    var commissionAmount = (totalAmount * commissionPercentage) / 100;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));
                    $('.result').show();
                } else {
                    alert('Please enter valid numbers.');
                }
            });
        });
</script>

<script>
    $(document).ready(function(){
        // Hide the option groups initially
        $('#option1, #option2, #option3, #option4, #option5').hide();
        
        // Listen for changes on the Tax Filer select element
        $('#tax').change(function(){
            var selectedValue = $(this).val();
            if(selectedValue === 'Panjab') {
                $('#option1').show();
                $('#option2').hide();
                $('#option3').hide();
                $('#option4').hide();
                $('#option5').hide();


            } else if(selectedValue === 'Sindh' ) {
                $('#option1').hide();
                $('#option2').show();
                $('#option3').hide();
                $('#option4').hide();
                $('#option5').hide();
            }
            else if(selectedValue === 'Balochistan' ) {
                $('#option1').hide();
                $('#option2').hide();
                $('#option3').show();
                $('#option4').hide();
                $('#option5').hide();

            }
            
            else if(selectedValue === 'Capital' ) {
                $('#option1').hide();
                $('#option2').hide();
                $('#option3').hide();
                $('#option4').show();
                $('#option5').hide();

            }
        });
    });
</script>


@endsection
