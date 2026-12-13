<?
/**
 * 
 */
class Kayan__Schema{
	
	function __construct($argument=array()){
		
	}

	# SINGLE EDITS .
		public function Single(){
			global $post;

            echo '<script type="application/ld+json">';

            	$Permalink = get_the_permalink( $post->ID );
			    $publish_date = get_the_date('Y-m-d');
			    $modified_date = get_the_modified_date('Y-m-d');
			    $sitename__schema = get_option('sitename__schema');
			    $logo__schema = get_option('logo__schema');
			    $post_author = get_userdata($post->post_author);
			    $Author__url = get_author_posts_url($post_author->ID);
			    $thumbnail_url = get_the_post_thumbnail_url( $post->ID );


            	# ImageObject
            		$hide_schema_ImageObject = get_option('hide_schema_ImageObject');
            		if( empty( $hide_schema_ImageObject ) && !empty( $sitename__schema ) && !empty( $logo__schema )  ) {
						$Kayan_ImageObject = get_post_meta( $post->ID,'Kayan_ImageObject',true);
						$Kayan_ImageObject = ( is_array( $Kayan_ImageObject ) ) ? $Kayan_ImageObject : array();
						#
						if( !isset( $Kayan_ImageObject['hide_schema_ImageObject'] ) || ( isset( $Kayan_ImageObject['hide_schema_ImageObject'] ) && empty( $Kayan_ImageObject['hide_schema_ImageObject'] ) ) ) {

							$defualt_ImageObject = get_option('Kayan_ImageObject');
							$defualt_ImageObject = ( is_array( $defualt_ImageObject ) ) ? $defualt_ImageObject : array();
							if( !isset( $defualt_ImageObject['description'] ) || ( isset( $defualt_ImageObject['description'] ) && empty( $defualt_ImageObject['description'] ) ) ) $defualt_ImageObject['description'] = wp_trim_words( $post->post_content,20);
							if( !isset( $defualt_ImageObject['contentLocation'] ) || ( isset( $defualt_ImageObject['contentLocation'] ) && empty( $defualt_ImageObject['contentLocation'] ) ) ) $defualt_ImageObject['contentLocation'] = '';
							#
							if( !isset( $Kayan_ImageObject['description'] ) || ( isset( $Kayan_ImageObject['description'] ) && empty( $Kayan_ImageObject['description'] ) ) ) $Kayan_ImageObject['description'] = $defualt_ImageObject['description'];
							if( !isset( $Kayan_ImageObject['contentLocation'] ) || ( isset( $Kayan_ImageObject['contentLocation'] ) && empty( $Kayan_ImageObject['contentLocation'] ) ) ) $Kayan_ImageObject['contentLocation'] = $defualt_ImageObject['contentLocation'];

							$thumbnail_url = get_the_post_thumbnail_url( $post->ID );
							if( !empty( $thumbnail_url ) ){
					            echo '{';
					                echo '"@context": "https://schema.org",';
					                echo '"@type": "ImageObject",';
					                echo '"url": "'.$Permalink.'",';
					                echo '"datePublished": "'.$publish_date.'",';
					                echo '"dateModified": "'.$modified_date.'",';
					                echo '"description": "'.$Kayan_ImageObject['description'].'",';
					                echo '"uploadDate": "'.date('Y-m-d H:i:s', strtotime($publish_date) ).'",';
					                echo '"contentUrl": "'.$thumbnail_url.'",';
					                echo '"contentLocation": "'.$Kayan_ImageObject['contentLocation'].'",';
					                echo '"publisher": {';
					                    echo '"@type": "Organization",';
					                    echo '"name": "'.$sitename__schema.'",';
					                    echo '"logo": {';
						                        echo '"@type": "ImageObject",';
						                        echo '"url": "'.$logo__schema.'"';
					                      	echo '}';
					                  	echo '},';
					                echo '"author": {';
					                    echo '"@type": "Person",';
					                    echo '"name": "'.$post_author->display_name.'"';
					                echo '}';
					            echo '}';
							}
						}
            		}

	     	 	echo '</script>';   
	     	 	echo '<script type="application/ld+json">';
            	# Kayan_Service .	
	          		$hide_schema_Service = get_option('hide_schema_Service');
	        		if( empty( $hide_schema_Service ) ) {
						$Kayan_Service = get_post_meta( $post->ID,'Kayan_Service',true);
						$Kayan_Service = ( is_array( $Kayan_Service ) ) ? $Kayan_Service : array();
						#
						if( !isset( $Kayan_Service['hide_schema_Service'] ) || ( isset( $Kayan_Service['hide_schema_Service'] ) && empty( $Kayan_Service['hide_schema_Service'] ) ) ) {

							$defualt_Service = get_option('Kayan_Service');
							$defualt_Service = ( is_array( $defualt_Service ) ) ? $defualt_Service : array();
							if( !isset( $defualt_Service['priceRange'] ) || ( isset( $defualt_Service['priceRange'] ) && empty( $defualt_Service['priceRange'] ) ) ) $defualt_Service['priceRange'] = '$';
							if( !isset( $defualt_Service['description'] ) || ( isset( $defualt_Service['description'] ) && empty( $defualt_Service['description'] ) ) ) $defualt_Service['description'] = wp_trim_words( $post->post_content,20);
							
							if( !isset( $defualt_Service['addressLocality'] ) || ( isset( $defualt_Service['addressLocality'] ) && empty( $defualt_Service['addressLocality'] ) ) ) $defualt_Service['addressLocality'] = '';
							if( !isset( $defualt_Service['postalCode'] ) || ( isset( $defualt_Service['postalCode'] ) && empty( $defualt_Service['postalCode'] ) ) ) $defualt_Service['postalCode'] = '';
							if( !isset( $defualt_Service['telephone'] ) || ( isset( $defualt_Service['telephone'] ) && empty( $defualt_Service['telephone'] ) ) ) $defualt_Service['telephone'] = '';
							if( !isset( $defualt_Service['addressCountry'] ) || ( isset( $defualt_Service['addressCountry'] ) && empty( $defualt_Service['addressCountry'] ) ) ) $defualt_Service['addressCountry'] = '';
							if( !isset( $defualt_Service['streetAddress'] ) || ( isset( $defualt_Service['streetAddress'] ) && empty( $defualt_Service['streetAddress'] ) ) ) $defualt_Service['streetAddress'] = '';
							if( !isset( $defualt_Service['addressRegion'] ) || ( isset( $defualt_Service['addressRegion'] ) && empty( $defualt_Service['addressRegion'] ) ) ) $defualt_Service['addressRegion'] = '';
							if( !isset( $defualt_Service['areaServed'] ) || ( isset( $defualt_Service['areaServed'] ) && empty( $defualt_Service['areaServed'] ) ) ) $defualt_Service['areaServed'] = '';
							if( !isset( $defualt_Service['OfferCatalog'] ) || ( isset( $defualt_Service['OfferCatalog'] ) && empty( $defualt_Service['OfferCatalog'] ) ) ) $defualt_Service['OfferCatalog'] = '';
							if( !isset( $defualt_Service['identifier'] ) || ( isset( $defualt_Service['identifier'] ) && empty( $defualt_Service['identifier'] ) ) ) $defualt_Service['identifier'] = '';
							if( !isset( $defualt_Service['additionalType'] ) || ( isset( $defualt_Service['additionalType'] ) && empty( $defualt_Service['additionalType'] ) ) ) $defualt_Service['additionalType'] = '';
							if( !isset( $defualt_Service['ratingValue'] ) || ( isset( $defualt_Service['ratingValue'] ) && empty( $defualt_Service['ratingValue'] ) ) ) $defualt_Service['ratingValue'] = '';
							if( !isset( $defualt_Service['reviewCount'] ) || ( isset( $defualt_Service['reviewCount'] ) && empty( $defualt_Service['reviewCount'] ) ) ) $defualt_Service['reviewCount'] = '';

							#
							if( !isset( $Kayan_Service['priceRange'] ) || ( isset( $Kayan_Service['priceRange'] ) && empty( $Kayan_Service['priceRange'] ) ) ) $Kayan_Service['priceRange'] = $defualt_Service['priceRange'];
							if( !isset( $Kayan_Service['description'] ) || ( isset( $Kayan_Service['description'] ) && empty( $Kayan_Service['description'] ) ) ) $Kayan_Service['description'] = $defualt_Service['description'];

							if( !isset( $Kayan_Service['addressLocality'] ) || ( isset( $Kayan_Service['addressLocality'] ) && empty( $Kayan_Service['addressLocality'] ) ) ) $Kayan_Service['addressLocality'] = $defualt_Service['addressLocality'];
							if( !isset( $Kayan_Service['postalCode'] ) || ( isset( $Kayan_Service['postalCode'] ) && empty( $Kayan_Service['postalCode'] ) ) ) $Kayan_Service['postalCode'] = $defualt_Service['postalCode'];
							if( !isset( $Kayan_Service['telephone'] ) || ( isset( $Kayan_Service['telephone'] ) && empty( $Kayan_Service['telephone'] ) ) ) $Kayan_Service['telephone'] = $defualt_Service['telephone'];
							if( !isset( $Kayan_Service['addressCountry'] ) || ( isset( $Kayan_Service['addressCountry'] ) && empty( $Kayan_Service['addressCountry'] ) ) ) $Kayan_Service['addressCountry'] = $defualt_Service['addressCountry'];
							if( !isset( $Kayan_Service['streetAddress'] ) || ( isset( $Kayan_Service['streetAddress'] ) && empty( $Kayan_Service['streetAddress'] ) ) ) $Kayan_Service['streetAddress'] = $defualt_Service['streetAddress'];
							if( !isset( $Kayan_Service['addressRegion'] ) || ( isset( $Kayan_Service['addressRegion'] ) && empty( $Kayan_Service['addressRegion'] ) ) ) $Kayan_Service['addressRegion'] = $defualt_Service['addressRegion'];
							if( !isset( $Kayan_Service['areaServed'] ) || ( isset( $Kayan_Service['areaServed'] ) && empty( $Kayan_Service['areaServed'] ) ) ) $Kayan_Service['areaServed'] = $defualt_Service['areaServed'];
							if( !isset( $Kayan_Service['OfferCatalog'] ) || ( isset( $Kayan_Service['OfferCatalog'] ) && empty( $Kayan_Service['OfferCatalog'] ) ) ) $Kayan_Service['OfferCatalog'] = $defualt_Service['OfferCatalog'];
							if( !isset( $Kayan_Service['identifier'] ) || ( isset( $Kayan_Service['identifier'] ) && empty( $Kayan_Service['identifier'] ) ) ) $Kayan_Service['identifier'] = $defualt_Service['identifier'];
							if( !isset( $Kayan_Service['additionalType'] ) || ( isset( $Kayan_Service['additionalType'] ) && empty( $Kayan_Service['additionalType'] ) ) ) $Kayan_Service['additionalType'] = $defualt_Service['additionalType'];
							if( !isset( $Kayan_Service['ratingValue'] ) || ( isset( $Kayan_Service['ratingValue'] ) && empty( $Kayan_Service['ratingValue'] ) ) ) $Kayan_Service['ratingValue'] = $defualt_Service['ratingValue'];
							if( !isset( $Kayan_Service['reviewCount'] ) || ( isset( $Kayan_Service['reviewCount'] ) && empty( $Kayan_Service['reviewCount'] ) ) ) $Kayan_Service['reviewCount'] = $defualt_Service['reviewCount'];

							if( !empty( $thumbnail_url ) ){
				                echo '{';
				                  	echo '"@context": "https://schema.org",';
				                  	echo '"@type": "Service",';
				                  	echo '"serviceType": "'.$post->post_title.'",';
				                  	echo '"provider": {';
					                    echo '"@type": "LocalBusiness",';
					                    echo '"name": "'.$post->post_title.'",';
					                    echo '"url": "'.$Permalink.'",';
					                    echo '"priceRange": "'.$Kayan_Service['priceRange'].'",';
					                    echo '"image": "'.$thumbnail_url.'",';
					                    echo '"address": {';
					                        echo '"@type": "PostalAddress",';
					                        echo '"addressLocality": "'.$Kayan_Service['addressLocality'].'",';
					                        echo '"postalCode": "'.$Kayan_Service['postalCode'].'",';
					                        echo '"telephone": "'.$Kayan_Service['telephone'].'",';
					                        echo '"addressCountry": "'.$Kayan_Service['addressCountry'].'",';
					                        echo '"streetAddress": "'.$Kayan_Service['streetAddress'].'",';
					                        echo '"addressRegion": "'.$Kayan_Service['addressRegion'].'"';
				                      	echo '}';
				                  	echo '},';
				                  	echo '"areaServed": {';
										echo '"@type": "Place",';
										echo '"name": "'.$Kayan_Service['areaServed'].'"';
				                  	echo '},';
				                  	echo '"description": "'.$Kayan_Service['description'].'",';
				                  	echo '"url": "'.$Permalink.'",';
				                  	echo '"hasOfferCatalog": {';
					                    echo '"@type":"OfferCatalog",';
					                    echo '"name" : "'.$Kayan_Service['OfferCatalog'].'"';
				                    echo '},';
				                  	echo '"identifier": "'.$Kayan_Service['identifier'].'",';
				                  	echo '"additionalType": "'.$Kayan_Service['additionalType'].'"';
				                  	/*echo '"aggregateRating": {';
					                    echo '"@type": "AggregateRating",';
					                    echo '"ratingValue": "'.$Kayan_Service['ratingValue'].'",';
					                    echo '"reviewCount": "'.$Kayan_Service['reviewCount'].'"';
				                  	echo '}';*/
				                echo '}';
							}
						}
					}
			 	echo '</script>';

				# 
				echo '<script type="application/ld+json">';
	          		$hide_schema_Article = get_option('hide_schema_Article');
	        		if( empty( $hide_schema_Article ) ) {
						$Kayan_Article = get_post_meta( $post->ID,'Kayan_Article',true);
						$Kayan_Article = ( is_array( $Kayan_Article ) ) ? $Kayan_Article : array();
						#
						if( !isset( $Kayan_Article['hide_schema_Article'] ) || ( isset( $Kayan_Article['hide_schema_Article'] ) && empty( $Kayan_Article['hide_schema_Article'] ) ) ) {

							$defualt_Service = get_option('Kayan_Article');
							$defualt_Service = ( is_array( $defualt_Service ) ) ? $defualt_Service : array();
							if( !isset( $defualt_Service['headline'] ) || ( isset( $defualt_Service['headline'] ) && empty( $defualt_Service['headline'] ) ) ) $defualt_Service['headline'] = wp_trim_words( $post->post_content,20);
							if( !isset( $defualt_Service['description'] ) || ( isset( $defualt_Service['description'] ) && empty( $defualt_Service['description'] ) ) ) $defualt_Service['description'] = '';
							if( !isset( $defualt_Service['articleBody'] ) || ( isset( $defualt_Service['articleBody'] ) && empty( $defualt_Service['articleBody'] ) ) ) $defualt_Service['articleBody'] = '';

							#
							if( !isset( $Kayan_Article['description'] ) || ( isset( $Kayan_Article['description'] ) && empty( $Kayan_Article['description'] ) ) ) $Kayan_Article['description'] = $defualt_Service['description'];
							if( !isset( $Kayan_Article['headline'] ) || ( isset( $Kayan_Article['headline'] ) && empty( $Kayan_Article['headline'] ) ) ) $Kayan_Article['headline'] = $defualt_Service['headline'];
							if( !isset( $Kayan_Article['articleBody'] ) || ( isset( $Kayan_Article['articleBody'] ) && empty( $Kayan_Article['articleBody'] ) ) ) $Kayan_Article['articleBody'] = $defualt_Service['articleBody'];

							if( !empty( $thumbnail_url ) ){
						        echo '{';
						          	echo '"@context": "https://schema.org",';
						          	echo '"@type": "Article",';
						          	echo '"author": {';
						                echo '"@type": "Person",';
						                echo '"name": "'.$post_author->display_name.'",';
						                echo '"url": "'.$Author__url.'"';
						          	echo '},';
						          	echo '"headline": "'.$Kayan_Article['headline'].'",';
						          	echo '"image": [';
						            	echo '"'.$thumbnail_url.'"';
						          	echo '],';
						          	echo '"datePublished": "'.date('c', strtotime( $publish_date) ).'",';
						          	echo '"dateModified": "'.date('c', strtotime( $modified_date) ).'",';
						          	echo '"publisher": {';
					                    echo '"@type": "Organization",';
					                    echo '"name": "'.$sitename__schema.'",';
				                    	echo '"logo": {';
					                        echo '"@type": "ImageObject",';
					                        echo '"url": "'.$logo__schema.'"';
				                      	echo '}';
				                  	echo '},';
						          	echo '"description": "'.$defualt_Service['description'].'",';
						          	echo '"articleBody": "'.$Kayan_Article['articleBody'].'"';
						        echo '}';
							}
						}
					}
			 	echo '</script>';
			 	## faqs
			 	echo '<script type="application/ld+json">';
	          		$hide_schema_faqs = get_option('hide_schema_faqs');
	        		if( empty( $hide_schema_faqs ) ) {

					    $questionsMeta = get_post_meta($post->ID, 'kayan__faqs', true);
					    $questionsMeta = ( ( is_array( $questionsMeta ) ) ) ? $questionsMeta : array();
					    if( !empty( $questionsMeta ) ){

						    $questions = array();
						    if(!empty($questionsMeta)){
						        foreach( $questionsMeta as $q ) {
						            if( !empty($q['question']) ) {
						                $questions[] = $q;
						            }
						        }
						    }
				            echo '{';
				                echo '"@context": "https://schema.org",';
				                echo '"@type": "FAQPage",';
				                echo '"mainEntity": [';
				                    foreach( $questions as $i => $faq ){
				                        $i++;
				                        echo '{';
				                        echo '"@type": "Question",';
				                        echo '"name": "'.$faq['question'].'",';
				                        echo '"acceptedAnswer": {';
				                            echo '"@type": "Answer",';
				                            echo '"text": "'.$faq['answer'].'"';
				                            echo '}';
				                        echo '}';
				                        if( $i < count($questions) ){
				                            echo ',';
				                        }
				                    }
				                echo ']';
				            echo '}';
					    }
						
					}

            	echo '</script>';
            	## Rating Schema
            	echo '<script type="application/ld+json">';
	          		$hide_schema_Rating = get_option('hide_schema_Rating');
	        		if( empty( $hide_schema_Rating ) ) {
						$Kayan__Rating = get_post_meta( $post->ID,'Kayan__Rating',true);
						$Kayan__Rating = ( is_array( $Kayan__Rating ) ) ? $Kayan__Rating : array();
						#
						if( !isset( $Kayan__Rating['hide_schema_rating'] ) || ( isset( $Kayan__Rating['hide_schema_rating'] ) && empty( $Kayan__Rating['hide_schema_rating'] ) ) ) {

							$defualt_Rating = get_option('Kayan_Rating');
							$defualt_Rating = ( is_array( $defualt_Rating ) ) ? $defualt_Rating : array();

							# # Get Option
							if( !isset( $defualt_Rating['RatingValue_def'] ) || ( isset( $defualt_Rating['RatingValue_def'] ) && empty( $defualt_Rating['RatingValue_def'] ) ) ) $defualt_Rating['RatingValue_def'] = '';
							#
							if( !isset( $defualt_Rating['Best_Rating_def'] ) || ( isset( $defualt_Rating['Best_Rating_def'] ) && empty( $defualt_Rating['Best_Rating_def'] ) ) ) $defualt_Rating['Best_Rating_def'] = '';
							#
							if( !isset( $defualt_Rating['RatingCount_def'] ) || ( isset( $defualt_Rating['RatingCount_def'] ) && empty( $defualt_Rating['RatingCount_def'] ) ) ) $defualt_Rating['RatingCount_def'] = '';

							# post meta
							
							if( !isset( $Kayan__Rating['Rating_Value'] ) || ( isset( $Kayan__Rating['Rating_Value'] ) && empty( $Kayan__Rating['Rating_Value'] ) ) ) $Kayan__Rating['Rating_Value'] = $defualt_Rating['RatingValue_def'];

							if( !isset( $Kayan__Rating['Best_Rating'] ) || ( isset( $Kayan__Rating['Best_Rating'] ) && empty( $Kayan__Rating['Best_Rating'] ) ) ) $Kayan__Rating['Best_Rating'] = $defualt_Rating['Best_Rating_def'];

							if( !isset( $Kayan__Rating['Rating_Count'] ) || ( isset( $Kayan__Rating['Rating_Count'] ) && empty( $Kayan__Rating['Rating_Count'] ) ) ) $Kayan__Rating['Rating_Count'] = $defualt_Rating['RatingCount_def'];


							if( !empty( $Kayan__Rating['Rating_Value'] ) ){
						        echo '{';
						          	echo '"@context": "https://schema.org",';
						          	echo '"@type": "CreativeWorkSeries",';
								    echo '"name": "'.$post->post_title.'",';
								    echo '"aggregateRating": {';
								        echo '"@type": "AggregateRating",';
								        echo '"ratingValue": "'.$Kayan__Rating['Rating_Value'].'",';
								        echo '"bestRating": "'.$Kayan__Rating['Best_Rating'].'",';
								        echo '"ratingCount": "'.$Kayan__Rating['Rating_Count'].'"';
								    echo '}';

						        echo '}';
							}
						}
					}
			 	echo '</script>';
		}

	# ARCHIVE EDITS .
		public function Archive(){
			
		}

	# PAGES EDITS .
		public function Page(){
			
		}

	public function Author(){
	
	}
	# HOME EDITS .	
		public function Home(){
			

			$Kayan_Schema_business = get_option('Kayan_Schema_business');
			$Kayan_Schema_business = ( is_array( $Kayan_Schema_business ) ) ? $Kayan_Schema_business : array();

			$logo__schema = get_option('logo__schema');

			if( !isset( $Kayan_Schema_business['hide_schema_business'] ) || ( isset( $Kayan_Schema_business['hide_schema_business'] ) && empty( $Kayan_Schema_business['hide_schema_business'] ) ) ) {

		        echo '<script type="application/ld+json">';
			        echo '{';
			          	echo '"@context": "https://schema.org",';
			          	echo '"@type": "LocalBusiness",';
			          	echo '"name": "'.( ( isset( $Kayan_Schema_business['Business_Name'] ) && !empty( $Kayan_Schema_business['Business_Name'] ) ) ? $Kayan_Schema_business['Business_Name'] : '' ).'",';
			          	echo '"description": "'.( ( isset( $Kayan_Schema_business['description'] ) && !empty( $Kayan_Schema_business['description'] ) ) ? $Kayan_Schema_business['description'] : '' ).'",';
			          	echo '"address": {';
				            echo '"@type": "PostalAddress",';
				            echo '"streetAddress": "'.( ( isset( $Kayan_Schema_business['Street_Address'] ) && !empty( $Kayan_Schema_business['Street_Address'] ) ) ? $Kayan_Schema_business['Street_Address'] : '' ).'",';
				            echo '"addressLocality": "'.( ( isset( $Kayan_Schema_business['City'] ) && !empty( $Kayan_Schema_business['City'] ) ) ? $Kayan_Schema_business['City'] : '' ).'",';
				            echo '"addressRegion": "'.( ( isset( $Kayan_Schema_business['State'] ) && !empty( $Kayan_Schema_business['State'] ) ) ? $Kayan_Schema_business['State'] : '' ).'",';
				            echo '"postalCode": "'.( ( isset( $Kayan_Schema_business['Postal_Code'] ) && !empty( $Kayan_Schema_business['Postal_Code'] ) ) ? $Kayan_Schema_business['Postal_Code'] : '' ).'",';
				            echo '"addressCountry": "'.( ( isset( $Kayan_Schema_business['Country'] ) && !empty( $Kayan_Schema_business['Country'] ) ) ? $Kayan_Schema_business['Country'] : '' ).'"';
			          	echo '},';
			          	echo '"telephone": "'.( ( isset( $Kayan_Schema_business['telephone'] ) && !empty( $Kayan_Schema_business['telephone'] ) ) ? $Kayan_Schema_business['telephone'] : '' ).'",';
			            echo '"url": "'.home_url().'",';
			            echo '"image": "'.( ( !empty( $logo__schema ) ) ? $logo__schema : '' ).'",';
			            echo '"openingHours": "'.( ( isset( $Kayan_Schema_business['openingHours'] ) && !empty( $Kayan_Schema_business['openingHours'] ) ) ? $Kayan_Schema_business['openingHours'] : '' ).'",';
			            echo '"priceRange": "'.( ( isset( $Kayan_Schema_business['Price_Range'] ) && !empty( $Kayan_Schema_business['Price_Range'] ) ) ? $Kayan_Schema_business['Price_Range'] : '' ).'",';
			          	/*echo '"socialMedia": {';
				            echo '"Facebook": "'.( ( isset( $Kayan_Schema_business['Facebook'] ) && !empty( $Kayan_Schema_business['Facebook'] ) ) ? $Kayan_Schema_business['Facebook'] : '' ).'",';
				            echo '"Twitter": "'.( ( isset( $Kayan_Schema_business['Twitter'] ) && !empty( $Kayan_Schema_business['Twitter'] ) ) ? $Kayan_Schema_business['Twitter'] : '' ).'",';
				            echo '"Instagram": "'.( ( isset( $Kayan_Schema_business['Instagram'] ) && !empty( $Kayan_Schema_business['Instagram'] ) ) ? $Kayan_Schema_business['Instagram'] : '' ).'",';
				            echo '"Pinterest": "'.( ( isset( $Kayan_Schema_business['Pinterest'] ) && !empty( $Kayan_Schema_business['Pinterest'] ) ) ? $Kayan_Schema_business['Pinterest'] : '' ).'",';
				            echo '"Linkedin": "'.( ( isset( $Kayan_Schema_business['Linkedin'] ) && !empty( $Kayan_Schema_business['Linkedin'] ) ) ? $Kayan_Schema_business['Linkedin'] : '' ).'",';
				            echo '"Soundcloud": "'.( ( isset( $Kayan_Schema_business['Soundcloud'] ) && !empty( $Kayan_Schema_business['Soundcloud'] ) ) ? $Kayan_Schema_business['Soundcloud'] : '' ).'",';
				            echo '"Tumblr": "'.( ( isset( $Kayan_Schema_business['Tumblr'] ) && !empty( $Kayan_Schema_business['Tumblr'] ) ) ? $Kayan_Schema_business['Tumblr'] : '' ).'",';
				            echo '"Youtube": "'.( ( isset( $Kayan_Schema_business['Youtube'] ) && !empty( $Kayan_Schema_business['Youtube'] ) ) ? $Kayan_Schema_business['Youtube'] : '' ).'"';
			          	echo '},';*/
			          	echo '"aggregateRating": {';
				            echo '"@type": "AggregateRating",';
				            echo '"ratingValue": "'.( ( isset( $Kayan_Schema_business['ratingValue'] ) && !empty( $Kayan_Schema_business['ratingValue'] ) ) ? $Kayan_Schema_business['ratingValue'] : '' ).'",';
				            echo '"reviewCount": "'.( ( isset( $Kayan_Schema_business['Rating_Count'] ) && !empty( $Kayan_Schema_business['Rating_Count'] ) ) ? $Kayan_Schema_business['Rating_Count'] : '' ).'"';
			          	echo '}';
			          	#echo '"website": "'.home_url().'",';
			          	/*echo '"serviceOffered": {';
				            echo '"@type": "Service",';
				            echo '"url": "'.home_url().'",';
				            echo '"name": "'.( ( isset( $Kayan_Schema_business['Service_Offered_Name'] ) && !empty( $Kayan_Schema_business['Service_Offered_Name'] ) ) ? $Kayan_Schema_business['Service_Offered_Name'] : '' ).'"';
			          	echo '},'*/;
			          	#echo '"operationDays": "'.( ( isset( $Kayan_Schema_business['Operation_Days'] ) && !empty( $Kayan_Schema_business['Operation_Days'] ) ) ? $Kayan_Schema_business['Operation_Days'] : '' ).'"';
			        echo '}';
		        echo '</script>';

			}
			## Schema SearchAction
		 	$Kayan_Schema_websites = get_option('Kayan_Schema_websites');
		 	$Kayan_Schema_websites = ( is_array( $Kayan_Schema_websites ) ) ? $Kayan_Schema_websites : array();
		 	if( !isset( $Kayan_Schema_websites['hide_schema_websites'] ) || ( isset( $Kayan_Schema_websites['hide_schema_websites'] ) && empty( $Kayan_Schema_websites['hide_schema_websites'] ) ) ) {
            	echo '<script type="application/ld+json">';
					echo '{';
						echo '"@context": "https://schema.org",';
						echo '"@type": "WebSite",';
						echo '"url": "'.home_url().'",';
						echo '"potentialAction": {';
							echo '"@type": "SearchAction",';
							echo '"target": "'.home_url().'/?s={s}",';
							echo '"query-input": "required name=s"';
						echo '}';
					echo '}';
				echo '</script>';
			}

		}

	public function insert__schema(){

		$validate__schema = get_option('validate__schema');

		if( !empty( $validate__schema ) ) return ;

		if ( function_exists( 'kayan_seo_uses_modern_schema' ) && kayan_seo_uses_modern_schema() ) {
			return;
		}

		if( is_home() ) $this->Home();

		if( is_page() ) $this->Page();

		if( is_single() ) $this->Single();

		if( is_archive() || is_category() || is_tax() ) $this->Archive();

		if( is_author() ) $this->Author();
	}

	public function Setup(){
		if ( function_exists( 'kayan_seo_uses_modern_schema' ) && kayan_seo_uses_modern_schema() ) {
			return;
		}
		add_action( 'wp_head', array( $this, 'insert__schema' ) );
	}
}
$Kayan__Schema_instance = new Kayan__Schema();
$Kayan__Schema_instance->Setup();
