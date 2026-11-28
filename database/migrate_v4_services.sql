USE `oishi_enterprise`;

ALTER TABLE `services`
  ADD COLUMN `category_group` VARCHAR(100) NOT NULL DEFAULT 'Civil & Infrastructure' AFTER `slug`,
  ADD COLUMN `deliverables` TEXT NULL AFTER `full_description`,
  ADD COLUMN `image_path` VARCHAR(255) NULL AFTER `deliverables`,
  ADD COLUMN `meta_title` VARCHAR(255) NULL AFTER `image_path`,
  ADD COLUMN `meta_description` TEXT NULL AFTER `meta_title`;

DELETE FROM `services`;

INSERT INTO `services` (`icon_key`, `title`, `slug`, `category_group`, `short_description`, `full_description`, `deliverables`, `image_path`, `meta_title`, `meta_description`, `sort_order`, `is_active`) VALUES
(
  'office',
  'Civil & Building Construction',
  'civil-building-construction',
  'Civil & Infrastructure',
  'Residential, commercial, institutional and government buildings; structural and ancillary works.',
  'We execute multi-storied residential, commercial, defense, and government institutional buildings with strict adherence to PWD, LGED, MES, and CAAB structural standards—covering RCC foundations, piling, finishing, and ancillary infrastructure.',
  'Multi-storied RCC & institutional building construction|Deep piling, foundation & structural framing|Architectural finishing, MEP integration & QA/QC testing|Turnkey defense & government facility handover',
  'assets/images/building-restored.jpg',
  'Civil & Building Construction | M/S Oishi Enterprise',
  '1st Class Government Contractor for residential, commercial, institutional, and defense building construction in Bangladesh.',
  1, 1
),
(
  'layers',
  'Steel Structure & Industrial Construction',
  'steel-structure-industrial-construction',
  'Civil & Infrastructure',
  'Steel sheds, industrial structures, fabrication, erection and warehouse-related works.',
  'End-to-end pre-engineered steel buildings (PEB), heavy industrial sheds, aircraft hangars, and logistics warehouses engineered for high load capacity, rapid erection, and long-term structural durability.',
  'Pre-engineered steel buildings (PEB) & industrial sheds|Structural steel fabrication, welding & precision erection|Industrial flooring, roofing & cladding systems|Warehouse, depot & workshop civil-steel integration',
  'assets/images/construction.jpg',
  'Steel Structure & Industrial Construction | M/S Oishi Enterprise',
  'Pre-engineered steel structures, industrial sheds, fabrication, and warehouse construction across Bangladesh.',
  2, 1
),
(
  'truck',
  'Road & Infrastructure Development',
  'road-infrastructure-development',
  'Civil & Infrastructure',
  'Roads, drainage, infrastructure development, earthworks and site development.',
  'Comprehensive highway, cantonment road, bridge, culvert, and storm drainage engineering delivered with our company-owned fleet of excavators, rollers, pavers, and dump trucks.',
  'Bituminous carpeting, RCC roads & expressway corridors|Bridges, box culverts & retaining wall structures|Urban storm drainage & roadside kerb networks|Heavy compaction, sub-base & earthwork grading',
  'assets/images/highway.jpg',
  'Road & Infrastructure Development | M/S Oishi Enterprise',
  'Roads, bridges, drainage, and public infrastructure development by M/S Oishi Enterprise.',
  3, 1
),
(
  'shield',
  'River Protection & Flood Control',
  'river-protection-flood-control',
  'Civil & Infrastructure',
  'Riverbank protection, revetment, embankment and erosion-control works.',
  'Specialized hydraulic and geotechnical protection works including CC block revetment, geo-bag dumping, embankment strengthening, and river erosion control for vulnerable waterways and port zones.',
  'CC block & geo-textile riverbank revetment|Flood control embankments & slope stabilization|Dredging support & erosion-control engineering|Port, jetty & coastal protection infrastructure',
  'assets/images/road.jpg',
  'River Protection & Flood Control | M/S Oishi Enterprise',
  'Riverbank protection, revetment, embankment, and flood erosion-control engineering in Bangladesh.',
  4, 1
),
(
  'energy',
  'Electrical & Electromechanical Works',
  'electrical-electromechanical-works',
  'Electromechanical & Energy',
  'Electrical installations, substations, transformers, power distribution and lighting.',
  'Licensed ABC Category (C20230008455) electrical and electromechanical contractor delivering 33/11kV substations, HT/LT distribution lines, expressway LED road lighting, and Horizontal Directional Drilling (HDD) underground cabling.',
  '33/11kV substation, transformer & switchgear installation|Expressway & cantonment LED road lighting (Purbachal 300ft)|Horizontal Directional Drilling (HDD) underground utility routing|HT/LT overhead & underground power distribution networks',
  'assets/images/power-restored.jpg',
  'Electrical & Electromechanical Works | M/S Oishi Enterprise',
  'ABC-licensed 33/11kV substations, road lighting, HDD utility drilling, and electromechanical works.',
  5, 1
),
(
  'solar',
  'Solar Energy Solutions',
  'solar-energy-solutions',
  'Electromechanical & Energy',
  'Solar power systems and related electrical installations.',
  'Clean, resilient on-grid and off-grid solar photovoltaic power plants, rooftop institutional arrays, and solar street lighting engineered for government complexes, defense bases, and industrial facilities.',
  'Institutional & industrial rooftop solar PV systems|On-grid net-metered & hybrid battery storage plants|Solar-powered street & perimeter security lighting|Inverter, earthing & lightning protection integration',
  'assets/images/solar-restored.jpg',
  'Solar Energy Solutions | M/S Oishi Enterprise',
  'Solar power systems, rooftop PV arrays, and renewable electrical installations in Bangladesh.',
  6, 1
),
(
  'pipe',
  'Water Supply & Treatment',
  'water-supply-treatment',
  'Electromechanical & Energy',
  'Deep tube wells, water supply systems, iron removal plants, pumping and water infrastructure.',
  'Turnkey potable water infrastructure including deep tube wells, high-capacity iron removal and water treatment plants, overhead reservoirs, and pressurized distribution pipelines.',
  'Deep tube well drilling & submersible pumping stations|Iron removal & municipal water treatment plants|Overhead water tanks & pressurized pipe networks|Water quality testing & electromechanical automation',
  'assets/images/iron-removal.jpg',
  'Water Supply & Treatment | M/S Oishi Enterprise',
  'Deep tube wells, iron removal plants, pumping stations, and water supply infrastructure.',
  7, 1
),
(
  'hard-hat',
  'Land Development & Earthworks',
  'land-development-earthworks',
  'Civil & Infrastructure',
  'Land filling, excavation, site preparation, leveling and development.',
  'Large-scale land reclamation, hydraulic sand filling, bulk excavation, soil compaction, and precision site leveling backed by company-owned dredgers, bulldozers, and excavators.',
  'Hydraulic sand filling & bulk land reclamation|Deep excavation, trenching & earth-moving operations|Precision laser leveling & geotechnical compaction|Industrial, housing & cantonment plot preparation',
  'assets/images/site-development.png',
  'Land Development & Earthworks | M/S Oishi Enterprise',
  'Land filling, excavation, site preparation, and earthworks with company-owned heavy machinery.',
  8, 1
),
(
  'medical',
  'Medical Equipment Supply',
  'medical-equipment-supply',
  'Supply, Medical & Environment',
  'Procurement, supply, installation and institutional delivery of medical equipment.',
  'Approved importer and institutional supplier (DGDP, IRC/ERC) providing diagnostic, surgical, ICU, and laboratory medical equipment with installation, calibration, and warranty support.',
  'Direct import & institutional medical equipment procurement|Diagnostic, ICU, OT & laboratory equipment supply|On-site installation, commissioning & staff orientation|After-sales calibration & maintenance support',
  'assets/images/hospital.jpg',
  'Medical Equipment Supply | M/S Oishi Enterprise',
  'Procurement, import, installation, and institutional delivery of medical equipment in Bangladesh.',
  9, 1
),
(
  'briefcase',
  'Construction Materials & General Supply',
  'construction-materials-general-supply',
  'Supply, Medical & Environment',
  'Construction materials, industrial items, equipment and institutional supplies.',
  '1st Class Government Supplier & Indentor (DGDP Groups 1–12, NSSD Dhaka, Mongla Port) delivering certified construction materials, industrial machinery, electrical spares, and institutional goods.',
  'Certified stone chips, steel rebar, cement & bitumen supply|DGDP & defense group-wise general & technical stores|Industrial spare parts, safety gear & heavy tools|Timely nationwide logistics & warehouse dispatch',
  'assets/images/building.jpg',
  'Construction Materials & General Supply | M/S Oishi Enterprise',
  'Government & institutional supply of construction materials, industrial items, and technical equipment.',
  10, 1
),
(
  'tree',
  'Landscaping & Arboriculture',
  'landscaping-arboriculture',
  'Supply, Medical & Environment',
  'Tree plantation, landscaping, greenery and site beautification.',
  'Ecological site beautification, highway median plantation, institutional parks, turfing, and long-term arboriculture maintenance tailored to Bangladesh''s climate and urban corridors.',
  'Highway median & avenue tree plantation|Institutional parks, lawns & landscape architecture|Slope turfing & green-belt environmental buffers|Irrigation planning & seasonal arboriculture care',
  'assets/images/night-road-restored.jpg',
  'Landscaping & Arboriculture | M/S Oishi Enterprise',
  'Tree plantation, urban landscaping, greenery, and site beautification services.',
  11, 1
),
(
  'award',
  'Renovation & Maintenance',
  'renovation-maintenance',
  'Civil & Infrastructure',
  'Building renovation, maintenance, repair and improvement works.',
  'Scheduled and emergency civil, waterproofing, structural retrofitting, electrical rewiring, and interior modernization for active government offices, hospitals, and defense facilities.',
  'Structural repair, waterproofing & facade restoration|Interior remodeling & modern office fit-outs|Electrical, plumbing & HVAC system upgrades|Annual maintenance contracts (AMC) for institutions',
  'assets/images/building-hero.jpg',
  'Renovation & Maintenance | M/S Oishi Enterprise',
  'Building renovation, structural repair, waterproofing, and institutional maintenance works.',
  12, 1
);
