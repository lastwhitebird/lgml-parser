<?php

namespace LWB\LGMLParser;
use hafriedlander\Peg\Parser\Basic;

class LGML extends Basic {

/* Node:		indent:Spaces 	(adef:Adef adefs:Adefs Spaces
							(tc:TrailingComment
							|(trailingdot:/\.\s?/ trailingtext:/.* /)
							|(trailingcomma:"," Spaces (tc:TrailingComment)?)
							|(trailingcolon:":" Spaces 
								(tc:TrailingComment | (trailingcolontext:Literal2 Spaces (tc:TrailingComment)?))? 
								(
									(trailingsemicolon:";" (Spaces tc:TrailingComment)?)
									|(trailingslash:"/" (Spaces tc:TrailingComment)?)
								)?
							|(trailingsemicolon:";" (Spaces tc:TrailingComment)?)
							|(trailingslash:"/" (Spaces tc:TrailingComment)?)
							|""
							) 
				)  */
protected $match_Node_typestack = array('Node');
function match_Node ($stack = array()) {
	$matchrule = "Node"; $result = $this->construct($matchrule, $matchrule, null);
	$_91 = NULL;
	do {
		$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) {
			$this->store( $result, $subres, "indent" );
		}
		else { $_91 = FALSE; break; }
		$_89 = NULL;
		do {
			$matcher = 'match_'.'Adef'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "adef" );
			}
			else { $_89 = FALSE; break; }
			$matcher = 'match_'.'Adefs'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "adefs" );
			}
			else { $_89 = FALSE; break; }
			$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) { $this->store( $result, $subres ); }
			else { $_89 = FALSE; break; }
			$_87 = NULL;
			do {
				$_85 = NULL;
				do {
					$res_4 = $result;
					$pos_4 = $this->pos;
					$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
					$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
					if ($subres !== FALSE) {
						$this->store( $result, $subres, "tc" );
						$_85 = TRUE; break;
					}
					$result = $res_4;
					$this->pos = $pos_4;
					$_83 = NULL;
					do {
						$res_6 = $result;
						$pos_6 = $this->pos;
						$_9 = NULL;
						do {
							$stack[] = $result; $result = $this->construct( $matchrule, "trailingdot" ); 
							if (( $subres = $this->rx( '/\.\s?/' ) ) !== FALSE) {
								$result["text"] .= $subres;
								$subres = $result; $result = array_pop($stack);
								$this->store( $result, $subres, 'trailingdot' );
							}
							else {
								$result = array_pop($stack);
								$_9 = FALSE; break;
							}
							$stack[] = $result; $result = $this->construct( $matchrule, "trailingtext" ); 
							if (( $subres = $this->rx( '/.* /' ) ) !== FALSE) {
								$result["text"] .= $subres;
								$subres = $result; $result = array_pop($stack);
								$this->store( $result, $subres, 'trailingtext' );
							}
							else {
								$result = array_pop($stack);
								$_9 = FALSE; break;
							}
							$_9 = TRUE; break;
						}
						while(0);
						if( $_9 === TRUE ) { $_83 = TRUE; break; }
						$result = $res_6;
						$this->pos = $pos_6;
						$_81 = NULL;
						do {
							$res_11 = $result;
							$pos_11 = $this->pos;
							$_17 = NULL;
							do {
								$stack[] = $result; $result = $this->construct( $matchrule, "trailingcomma" ); 
								if (substr($this->string,$this->pos,1) == ',') {
									$this->pos += 1;
									$result["text"] .= ',';
									$subres = $result; $result = array_pop($stack);
									$this->store( $result, $subres, 'trailingcomma' );
								}
								else {
									$result = array_pop($stack);
									$_17 = FALSE; break;
								}
								$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
								$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
								if ($subres !== FALSE) {
									$this->store( $result, $subres );
								}
								else { $_17 = FALSE; break; }
								$res_16 = $result;
								$pos_16 = $this->pos;
								$_15 = NULL;
								do {
									$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
									$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
									if ($subres !== FALSE) {
										$this->store( $result, $subres, "tc" );
									}
									else { $_15 = FALSE; break; }
									$_15 = TRUE; break;
								}
								while(0);
								if( $_15 === FALSE) {
									$result = $res_16;
									$this->pos = $pos_16;
									unset( $res_16 );
									unset( $pos_16 );
								}
								$_17 = TRUE; break;
							}
							while(0);
							if( $_17 === TRUE ) { $_81 = TRUE; break; }
							$result = $res_11;
							$this->pos = $pos_11;
							$_79 = NULL;
							do {
								$_77 = NULL;
								do {
									$res_19 = $result;
									$pos_19 = $this->pos;
									$_54 = NULL;
									do {
										$stack[] = $result; $result = $this->construct( $matchrule, "trailingcolon" ); 
										if (substr($this->string,$this->pos,1) == ':') {
											$this->pos += 1;
											$result["text"] .= ':';
											$subres = $result; $result = array_pop($stack);
											$this->store( $result, $subres, 'trailingcolon' );
										}
										else {
											$result = array_pop($stack);
											$_54 = FALSE; break;
										}
										$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
										$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
										if ($subres !== FALSE) {
											$this->store( $result, $subres );
										}
										else { $_54 = FALSE; break; }
										$res_34 = $result;
										$pos_34 = $this->pos;
										$_33 = NULL;
										do {
											$_31 = NULL;
											do {
												$res_22 = $result;
												$pos_22 = $this->pos;
												$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
												$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
												if ($subres !== FALSE) {
													$this->store( $result, $subres, "tc" );
													$_31 = TRUE; break;
												}
												$result = $res_22;
												$this->pos = $pos_22;
												$_29 = NULL;
												do {
													$matcher = 'match_'.'Literal2'; $key = $matcher; $pos = $this->pos;
													$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
													if ($subres !== FALSE) {
														$this->store( $result, $subres, "trailingcolontext" );
													}
													else { $_29 = FALSE; break; }
													$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
													$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
													if ($subres !== FALSE) {
														$this->store( $result, $subres );
													}
													else { $_29 = FALSE; break; }
													$res_28 = $result;
													$pos_28 = $this->pos;
													$_27 = NULL;
													do {
														$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
														$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
														if ($subres !== FALSE) {
															$this->store( $result, $subres, "tc" );
														}
														else { $_27 = FALSE; break; }
														$_27 = TRUE; break;
													}
													while(0);
													if( $_27 === FALSE) {
														$result = $res_28;
														$this->pos = $pos_28;
														unset( $res_28 );
														unset( $pos_28 );
													}
													$_29 = TRUE; break;
												}
												while(0);
												if( $_29 === TRUE ) { $_31 = TRUE; break; }
												$result = $res_22;
												$this->pos = $pos_22;
												$_31 = FALSE; break;
											}
											while(0);
											if( $_31 === FALSE) { $_33 = FALSE; break; }
											$_33 = TRUE; break;
										}
										while(0);
										if( $_33 === FALSE) {
											$result = $res_34;
											$this->pos = $pos_34;
											unset( $res_34 );
											unset( $pos_34 );
										}
										$res_53 = $result;
										$pos_53 = $this->pos;
										$_52 = NULL;
										do {
											$_50 = NULL;
											do {
												$res_35 = $result;
												$pos_35 = $this->pos;
												$_41 = NULL;
												do {
													$stack[] = $result; $result = $this->construct( $matchrule, "trailingsemicolon" ); 
													if (substr($this->string,$this->pos,1) == ';') {
														$this->pos += 1;
														$result["text"] .= ';';
														$subres = $result; $result = array_pop($stack);
														$this->store( $result, $subres, 'trailingsemicolon' );
													}
													else {
														$result = array_pop($stack);
														$_41 = FALSE; break;
													}
													$res_40 = $result;
													$pos_40 = $this->pos;
													$_39 = NULL;
													do {
														$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
														$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
														if ($subres !== FALSE) {
															$this->store( $result, $subres );
														}
														else { $_39 = FALSE; break; }
														$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
														$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
														if ($subres !== FALSE) {
															$this->store( $result, $subres, "tc" );
														}
														else { $_39 = FALSE; break; }
														$_39 = TRUE; break;
													}
													while(0);
													if( $_39 === FALSE) {
														$result = $res_40;
														$this->pos = $pos_40;
														unset( $res_40 );
														unset( $pos_40 );
													}
													$_41 = TRUE; break;
												}
												while(0);
												if( $_41 === TRUE ) { $_50 = TRUE; break; }
												$result = $res_35;
												$this->pos = $pos_35;
												$_48 = NULL;
												do {
													$stack[] = $result; $result = $this->construct( $matchrule, "trailingslash" ); 
													if (substr($this->string,$this->pos,1) == '/') {
														$this->pos += 1;
														$result["text"] .= '/';
														$subres = $result; $result = array_pop($stack);
														$this->store( $result, $subres, 'trailingslash' );
													}
													else {
														$result = array_pop($stack);
														$_48 = FALSE; break;
													}
													$res_47 = $result;
													$pos_47 = $this->pos;
													$_46 = NULL;
													do {
														$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
														$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
														if ($subres !== FALSE) {
															$this->store( $result, $subres );
														}
														else { $_46 = FALSE; break; }
														$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
														$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
														if ($subres !== FALSE) {
															$this->store( $result, $subres, "tc" );
														}
														else { $_46 = FALSE; break; }
														$_46 = TRUE; break;
													}
													while(0);
													if( $_46 === FALSE) {
														$result = $res_47;
														$this->pos = $pos_47;
														unset( $res_47 );
														unset( $pos_47 );
													}
													$_48 = TRUE; break;
												}
												while(0);
												if( $_48 === TRUE ) { $_50 = TRUE; break; }
												$result = $res_35;
												$this->pos = $pos_35;
												$_50 = FALSE; break;
											}
											while(0);
											if( $_50 === FALSE) { $_52 = FALSE; break; }
											$_52 = TRUE; break;
										}
										while(0);
										if( $_52 === FALSE) {
											$result = $res_53;
											$this->pos = $pos_53;
											unset( $res_53 );
											unset( $pos_53 );
										}
										$_54 = TRUE; break;
									}
									while(0);
									if( $_54 === TRUE ) { $_77 = TRUE; break; }
									$result = $res_19;
									$this->pos = $pos_19;
									$_75 = NULL;
									do {
										$res_56 = $result;
										$pos_56 = $this->pos;
										$_62 = NULL;
										do {
											$stack[] = $result; $result = $this->construct( $matchrule, "trailingsemicolon" ); 
											if (substr($this->string,$this->pos,1) == ';') {
												$this->pos += 1;
												$result["text"] .= ';';
												$subres = $result; $result = array_pop($stack);
												$this->store( $result, $subres, 'trailingsemicolon' );
											}
											else {
												$result = array_pop($stack);
												$_62 = FALSE; break;
											}
											$res_61 = $result;
											$pos_61 = $this->pos;
											$_60 = NULL;
											do {
												$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
												$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
												if ($subres !== FALSE) {
													$this->store( $result, $subres );
												}
												else { $_60 = FALSE; break; }
												$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
												$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
												if ($subres !== FALSE) {
													$this->store( $result, $subres, "tc" );
												}
												else { $_60 = FALSE; break; }
												$_60 = TRUE; break;
											}
											while(0);
											if( $_60 === FALSE) {
												$result = $res_61;
												$this->pos = $pos_61;
												unset( $res_61 );
												unset( $pos_61 );
											}
											$_62 = TRUE; break;
										}
										while(0);
										if( $_62 === TRUE ) { $_75 = TRUE; break; }
										$result = $res_56;
										$this->pos = $pos_56;
										$_73 = NULL;
										do {
											$res_64 = $result;
											$pos_64 = $this->pos;
											$_70 = NULL;
											do {
												$stack[] = $result; $result = $this->construct( $matchrule, "trailingslash" ); 
												if (substr($this->string,$this->pos,1) == '/') {
													$this->pos += 1;
													$result["text"] .= '/';
													$subres = $result; $result = array_pop($stack);
													$this->store( $result, $subres, 'trailingslash' );
												}
												else {
													$result = array_pop($stack);
													$_70 = FALSE; break;
												}
												$res_69 = $result;
												$pos_69 = $this->pos;
												$_68 = NULL;
												do {
													$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
													$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
													if ($subres !== FALSE) {
														$this->store( $result, $subres );
													}
													else { $_68 = FALSE; break; }
													$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
													$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
													if ($subres !== FALSE) {
														$this->store( $result, $subres, "tc" );
													}
													else { $_68 = FALSE; break; }
													$_68 = TRUE; break;
												}
												while(0);
												if( $_68 === FALSE) {
													$result = $res_69;
													$this->pos = $pos_69;
													unset( $res_69 );
													unset( $pos_69 );
												}
												$_70 = TRUE; break;
											}
											while(0);
											if( $_70 === TRUE ) { $_73 = TRUE; break; }
											$result = $res_64;
											$this->pos = $pos_64;
											if (( $subres = $this->literal( '' ) ) !== FALSE) {
												$result["text"] .= $subres;
												$_73 = TRUE; break;
											}
											$result = $res_64;
											$this->pos = $pos_64;
											$_73 = FALSE; break;
										}
										while(0);
										if( $_73 === TRUE ) { $_75 = TRUE; break; }
										$result = $res_56;
										$this->pos = $pos_56;
										$_75 = FALSE; break;
									}
									while(0);
									if( $_75 === TRUE ) { $_77 = TRUE; break; }
									$result = $res_19;
									$this->pos = $pos_19;
									$_77 = FALSE; break;
								}
								while(0);
								if( $_77 === FALSE) { $_79 = FALSE; break; }
								$_79 = TRUE; break;
							}
							while(0);
							if( $_79 === TRUE ) { $_81 = TRUE; break; }
							$result = $res_11;
							$this->pos = $pos_11;
							$_81 = FALSE; break;
						}
						while(0);
						if( $_81 === TRUE ) { $_83 = TRUE; break; }
						$result = $res_6;
						$this->pos = $pos_6;
						$_83 = FALSE; break;
					}
					while(0);
					if( $_83 === TRUE ) { $_85 = TRUE; break; }
					$result = $res_4;
					$this->pos = $pos_4;
					$_85 = FALSE; break;
				}
				while(0);
				if( $_85 === FALSE) { $_87 = FALSE; break; }
				$_87 = TRUE; break;
			}
			while(0);
			if( $_87 === FALSE) { $_89 = FALSE; break; }
			$_89 = TRUE; break;
		}
		while(0);
		if( $_89 === FALSE) { $_91 = FALSE; break; }
		$_91 = TRUE; break;
	}
	while(0);
	if( $_91 === TRUE ) { return $this->finalise($result); }
	if( $_91 === FALSE) { return FALSE; }
}


/* Adef:		first:Literal Spaces &tc:TrailingComment | first:Literal (Spaces second:Literal2)?   */
protected $match_Adef_typestack = array('Adef');
function match_Adef ($stack = array()) {
	$matchrule = "Adef"; $result = $this->construct($matchrule, $matchrule, null);
	$_106 = NULL;
	do {
		$res_93 = $result;
		$pos_93 = $this->pos;
		$_97 = NULL;
		do {
			$matcher = 'match_'.'Literal'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "first" );
			}
			else { $_97 = FALSE; break; }
			$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) { $this->store( $result, $subres ); }
			else { $_97 = FALSE; break; }
			$matcher = 'match_'.'TrailingComment'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "tc" );
			}
			else { $_97 = FALSE; break; }
			$_97 = TRUE; break;
		}
		while(0);
		if( $_97 === TRUE ) { $_106 = TRUE; break; }
		$result = $res_93;
		$this->pos = $pos_93;
		$_104 = NULL;
		do {
			$matcher = 'match_'.'Literal'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "first" );
			}
			else { $_104 = FALSE; break; }
			$res_103 = $result;
			$pos_103 = $this->pos;
			$_102 = NULL;
			do {
				$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
				$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
				if ($subres !== FALSE) { $this->store( $result, $subres ); }
				else { $_102 = FALSE; break; }
				$matcher = 'match_'.'Literal2'; $key = $matcher; $pos = $this->pos;
				$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
				if ($subres !== FALSE) {
					$this->store( $result, $subres, "second" );
				}
				else { $_102 = FALSE; break; }
				$_102 = TRUE; break;
			}
			while(0);
			if( $_102 === FALSE) {
				$result = $res_103;
				$this->pos = $pos_103;
				unset( $res_103 );
				unset( $pos_103 );
			}
			$_104 = TRUE; break;
		}
		while(0);
		if( $_104 === TRUE ) { $_106 = TRUE; break; }
		$result = $res_93;
		$this->pos = $pos_93;
		$_106 = FALSE; break;
	}
	while(0);
	if( $_106 === TRUE ) { return $this->finalise($result); }
	if( $_106 === FALSE) { return FALSE; }
}


/* Adefs:		(Spaces "," Spaces adef:Adef)*  */
protected $match_Adefs_typestack = array('Adefs');
function match_Adefs ($stack = array()) {
	$matchrule = "Adefs"; $result = $this->construct($matchrule, $matchrule, null);
	while (true) {
		$res_113 = $result;
		$pos_113 = $this->pos;
		$_112 = NULL;
		do {
			$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) { $this->store( $result, $subres ); }
			else { $_112 = FALSE; break; }
			if (substr($this->string,$this->pos,1) == ',') {
				$this->pos += 1;
				$result["text"] .= ',';
			}
			else { $_112 = FALSE; break; }
			$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) { $this->store( $result, $subres ); }
			else { $_112 = FALSE; break; }
			$matcher = 'match_'.'Adef'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "adef" );
			}
			else { $_112 = FALSE; break; }
			$_112 = TRUE; break;
		}
		while(0);
		if( $_112 === FALSE) {
			$result = $res_113;
			$this->pos = $pos_113;
			unset( $res_113 );
			unset( $pos_113 );
			break;
		}
	}
	return $this->finalise($result);
}


/* Literal:	quoted:Quoted | simple:/([^\s\.,:;\/])+/   */
protected $match_Literal_typestack = array('Literal');
function match_Literal ($stack = array()) {
	$matchrule = "Literal"; $result = $this->construct($matchrule, $matchrule, null);
	$_117 = NULL;
	do {
		$res_114 = $result;
		$pos_114 = $this->pos;
		$matcher = 'match_'.'Quoted'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) {
			$this->store( $result, $subres, "quoted" );
			$_117 = TRUE; break;
		}
		$result = $res_114;
		$this->pos = $pos_114;
		$stack[] = $result; $result = $this->construct( $matchrule, "simple" ); 
		if (( $subres = $this->rx( '/([^\s\.,:;\/])+/' ) ) !== FALSE) {
			$result["text"] .= $subres;
			$subres = $result; $result = array_pop($stack);
			$this->store( $result, $subres, 'simple' );
			$_117 = TRUE; break;
		}
		else { $result = array_pop($stack); }
		$result = $res_114;
		$this->pos = $pos_114;
		$_117 = FALSE; break;
	}
	while(0);
	if( $_117 === TRUE ) { return $this->finalise($result); }
	if( $_117 === FALSE) { return FALSE; }
}


/* Literal2:	quoted:Quoted | simple:/([^\.,:;\/])+/   */
protected $match_Literal2_typestack = array('Literal2');
function match_Literal2 ($stack = array()) {
	$matchrule = "Literal2"; $result = $this->construct($matchrule, $matchrule, null);
	$_122 = NULL;
	do {
		$res_119 = $result;
		$pos_119 = $this->pos;
		$matcher = 'match_'.'Quoted'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) {
			$this->store( $result, $subres, "quoted" );
			$_122 = TRUE; break;
		}
		$result = $res_119;
		$this->pos = $pos_119;
		$stack[] = $result; $result = $this->construct( $matchrule, "simple" ); 
		if (( $subres = $this->rx( '/([^\.,:;\/])+/' ) ) !== FALSE) {
			$result["text"] .= $subres;
			$subres = $result; $result = array_pop($stack);
			$this->store( $result, $subres, 'simple' );
			$_122 = TRUE; break;
		}
		else { $result = array_pop($stack); }
		$result = $res_119;
		$this->pos = $pos_119;
		$_122 = FALSE; break;
	}
	while(0);
	if( $_122 === TRUE ) { return $this->finalise($result); }
	if( $_122 === FALSE) { return FALSE; }
}


/* LiteralQuoted:	quoted:Quoted */
protected $match_LiteralQuoted_typestack = array('LiteralQuoted');
function match_LiteralQuoted ($stack = array()) {
	$matchrule = "LiteralQuoted"; $result = $this->construct($matchrule, $matchrule, null);
	$matcher = 'match_'.'Quoted'; $key = $matcher; $pos = $this->pos;
	$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
	if ($subres !== FALSE) {
		$this->store( $result, $subres, "quoted" );
		return $this->finalise($result);
	}
	else { return FALSE; }
}


/* Spaces:		(/ \s /  |  ClosedComment)*  */
protected $match_Spaces_typestack = array('Spaces');
function match_Spaces ($stack = array()) {
	$matchrule = "Spaces"; $result = $this->construct($matchrule, $matchrule, null);
	while (true) {
		$res_131 = $result;
		$pos_131 = $this->pos;
		$_130 = NULL;
		do {
			$_128 = NULL;
			do {
				$res_125 = $result;
				$pos_125 = $this->pos;
				if (( $subres = $this->rx( '/ \s /' ) ) !== FALSE) {
					$result["text"] .= $subres;
					$_128 = TRUE; break;
				}
				$result = $res_125;
				$this->pos = $pos_125;
				$matcher = 'match_'.'ClosedComment'; $key = $matcher; $pos = $this->pos;
				$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
				if ($subres !== FALSE) {
					$this->store( $result, $subres );
					$_128 = TRUE; break;
				}
				$result = $res_125;
				$this->pos = $pos_125;
				$_128 = FALSE; break;
			}
			while(0);
			if( $_128 === FALSE) { $_130 = FALSE; break; }
			$_130 = TRUE; break;
		}
		while(0);
		if( $_130 === FALSE) {
			$result = $res_131;
			$this->pos = $pos_131;
			unset( $res_131 );
			unset( $pos_131 );
			break;
		}
	}
	return $this->finalise($result);
}


/* Quoted:		q:/["]/ quotedcontents:QuotedContents "$q" | q:/[']/ quotedcontents2:QuotedContents2 "$q"  */
protected $match_Quoted_typestack = array('Quoted');
function match_Quoted ($stack = array()) {
	$matchrule = "Quoted"; $result = $this->construct($matchrule, $matchrule, null);
	$_143 = NULL;
	do {
		$res_132 = $result;
		$pos_132 = $this->pos;
		$_136 = NULL;
		do {
			$stack[] = $result; $result = $this->construct( $matchrule, "q" ); 
			if (( $subres = $this->rx( '/["]/' ) ) !== FALSE) {
				$result["text"] .= $subres;
				$subres = $result; $result = array_pop($stack);
				$this->store( $result, $subres, 'q' );
			}
			else {
				$result = array_pop($stack);
				$_136 = FALSE; break;
			}
			$matcher = 'match_'.'QuotedContents'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "quotedcontents" );
			}
			else { $_136 = FALSE; break; }
			if (( $subres = $this->literal( ''.$this->expression($result, $stack, 'q').'' ) ) !== FALSE) { $result["text"] .= $subres; }
			else { $_136 = FALSE; break; }
			$_136 = TRUE; break;
		}
		while(0);
		if( $_136 === TRUE ) { $_143 = TRUE; break; }
		$result = $res_132;
		$this->pos = $pos_132;
		$_141 = NULL;
		do {
			$stack[] = $result; $result = $this->construct( $matchrule, "q" ); 
			if (( $subres = $this->rx( '/[\']/' ) ) !== FALSE) {
				$result["text"] .= $subres;
				$subres = $result; $result = array_pop($stack);
				$this->store( $result, $subres, 'q' );
			}
			else {
				$result = array_pop($stack);
				$_141 = FALSE; break;
			}
			$matcher = 'match_'.'QuotedContents2'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "quotedcontents2" );
			}
			else { $_141 = FALSE; break; }
			if (( $subres = $this->literal( ''.$this->expression($result, $stack, 'q').'' ) ) !== FALSE) { $result["text"] .= $subres; }
			else { $_141 = FALSE; break; }
			$_141 = TRUE; break;
		}
		while(0);
		if( $_141 === TRUE ) { $_143 = TRUE; break; }
		$result = $res_132;
		$this->pos = $pos_132;
		$_143 = FALSE; break;
	}
	while(0);
	if( $_143 === TRUE ) { return $this->finalise($result); }
	if( $_143 === FALSE) { return FALSE; }
}


/* QuotedContents:	( /\\.|[^"]/ )*  */
protected $match_QuotedContents_typestack = array('QuotedContents');
function match_QuotedContents ($stack = array()) {
	$matchrule = "QuotedContents"; $result = $this->construct($matchrule, $matchrule, null);
	while (true) {
		$res_147 = $result;
		$pos_147 = $this->pos;
		$_146 = NULL;
		do {
			if (( $subres = $this->rx( '/\\\\.|[^"]/' ) ) !== FALSE) { $result["text"] .= $subres; }
			else { $_146 = FALSE; break; }
			$_146 = TRUE; break;
		}
		while(0);
		if( $_146 === FALSE) {
			$result = $res_147;
			$this->pos = $pos_147;
			unset( $res_147 );
			unset( $pos_147 );
			break;
		}
	}
	return $this->finalise($result);
}


/* QuotedContents2:( /\\.|[^']/ )*  */
protected $match_QuotedContents2_typestack = array('QuotedContents2');
function match_QuotedContents2 ($stack = array()) {
	$matchrule = "QuotedContents2"; $result = $this->construct($matchrule, $matchrule, null);
	while (true) {
		$res_150 = $result;
		$pos_150 = $this->pos;
		$_149 = NULL;
		do {
			if (( $subres = $this->rx( '/\\\\.|[^\']/' ) ) !== FALSE) { $result["text"] .= $subres; }
			else { $_149 = FALSE; break; }
			$_149 = TRUE; break;
		}
		while(0);
		if( $_149 === FALSE) {
			$result = $res_150;
			$this->pos = $pos_150;
			unset( $res_150 );
			unset( $pos_150 );
			break;
		}
	}
	return $this->finalise($result);
}


/* TrailingComment: (l1:Commment1Line /.* / ) | lm:OpenCommmentMLine  */
protected $match_TrailingComment_typestack = array('TrailingComment');
function match_TrailingComment ($stack = array()) {
	$matchrule = "TrailingComment"; $result = $this->construct($matchrule, $matchrule, null);
	$_157 = NULL;
	do {
		$res_151 = $result;
		$pos_151 = $this->pos;
		$_154 = NULL;
		do {
			$matcher = 'match_'.'Commment1Line'; $key = $matcher; $pos = $this->pos;
			$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
			if ($subres !== FALSE) {
				$this->store( $result, $subres, "l1" );
			}
			else { $_154 = FALSE; break; }
			if (( $subres = $this->rx( '/.* /' ) ) !== FALSE) { $result["text"] .= $subres; }
			else { $_154 = FALSE; break; }
			$_154 = TRUE; break;
		}
		while(0);
		if( $_154 === TRUE ) { $_157 = TRUE; break; }
		$result = $res_151;
		$this->pos = $pos_151;
		$matcher = 'match_'.'OpenCommmentMLine'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) {
			$this->store( $result, $subres, "lm" );
			$_157 = TRUE; break;
		}
		$result = $res_151;
		$this->pos = $pos_151;
		$_157 = FALSE; break;
	}
	while(0);
	if( $_157 === TRUE ) { return $this->finalise($result); }
	if( $_157 === FALSE) { return FALSE; }
}


/* ClosingComment: cc:( "*" "/")  */
protected $match_ClosingComment_typestack = array('ClosingComment');
function match_ClosingComment ($stack = array()) {
	$matchrule = "ClosingComment"; $result = $this->construct($matchrule, $matchrule, null);
	$stack[] = $result; $result = $this->construct( $matchrule, "cc" ); 
	$_161 = NULL;
	do {
		if (substr($this->string,$this->pos,1) == '*') {
			$this->pos += 1;
			$result["text"] .= '*';
		}
		else { $_161 = FALSE; break; }
		if (substr($this->string,$this->pos,1) == '/') {
			$this->pos += 1;
			$result["text"] .= '/';
		}
		else { $_161 = FALSE; break; }
		$_161 = TRUE; break;
	}
	while(0);
	if( $_161 === TRUE ) {
		$subres = $result; $result = array_pop($stack);
		$this->store( $result, $subres, 'cc' );
		return $this->finalise($result);
	}
	if( $_161 === FALSE) {
		$result = array_pop($stack);
		return FALSE;
	}
}


/* ClosedComment: "/*" /([^\*]|\*(?![\/]))* / ClosingComment  */
protected $match_ClosedComment_typestack = array('ClosedComment');
function match_ClosedComment ($stack = array()) {
	$matchrule = "ClosedComment"; $result = $this->construct($matchrule, $matchrule, null);
	$_166 = NULL;
	do {
		if (( $subres = $this->literal( '/*' ) ) !== FALSE) { $result["text"] .= $subres; }
		else { $_166 = FALSE; break; }
		if (( $subres = $this->rx( '/([^\*]|\*(?![\/]))* /' ) ) !== FALSE) { $result["text"] .= $subres; }
		else { $_166 = FALSE; break; }
		$matcher = 'match_'.'ClosingComment'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) { $this->store( $result, $subres ); }
		else { $_166 = FALSE; break; }
		$_166 = TRUE; break;
	}
	while(0);
	if( $_166 === TRUE ) { return $this->finalise($result); }
	if( $_166 === FALSE) { return FALSE; }
}


/* Commment1Line: "//"  */
protected $match_Commment1Line_typestack = array('Commment1Line');
function match_Commment1Line ($stack = array()) {
	$matchrule = "Commment1Line"; $result = $this->construct($matchrule, $matchrule, null);
	if (( $subres = $this->literal( '//' ) ) !== FALSE) {
		$result["text"] .= $subres;
		return $this->finalise($result);
	}
	else { return FALSE; }
}


/* OpenCommmentMLine: "/*" /([^\*]|\*(?![\/]))*$/   */
protected $match_OpenCommmentMLine_typestack = array('OpenCommmentMLine');
function match_OpenCommmentMLine ($stack = array()) {
	$matchrule = "OpenCommmentMLine"; $result = $this->construct($matchrule, $matchrule, null);
	$_171 = NULL;
	do {
		if (( $subres = $this->literal( '/*' ) ) !== FALSE) { $result["text"] .= $subres; }
		else { $_171 = FALSE; break; }
		if (( $subres = $this->rx( '/([^\*]|\*(?![\/]))*$/' ) ) !== FALSE) { $result["text"] .= $subres; }
		else { $_171 = FALSE; break; }
		$_171 = TRUE; break;
	}
	while(0);
	if( $_171 === TRUE ) { return $this->finalise($result); }
	if( $_171 === FALSE) { return FALSE; }
}


/* ClosingCommentMLine: /([^\*]|\*(?![\/]))* / cc:ClosingComment  */
protected $match_ClosingCommentMLine_typestack = array('ClosingCommentMLine');
function match_ClosingCommentMLine ($stack = array()) {
	$matchrule = "ClosingCommentMLine"; $result = $this->construct($matchrule, $matchrule, null);
	$_175 = NULL;
	do {
		if (( $subres = $this->rx( '/([^\*]|\*(?![\/]))* /' ) ) !== FALSE) { $result["text"] .= $subres; }
		else { $_175 = FALSE; break; }
		$matcher = 'match_'.'ClosingComment'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) {
			$this->store( $result, $subres, "cc" );
		}
		else { $_175 = FALSE; break; }
		$_175 = TRUE; break;
	}
	while(0);
	if( $_175 === TRUE ) { return $this->finalise($result); }
	if( $_175 === FALSE) { return FALSE; }
}


/* IndentedDot:	indent:Spaces (orphandot:/\.\s?/ trailingtext:/.* /)  */
protected $match_IndentedDot_typestack = array('IndentedDot');
function match_IndentedDot ($stack = array()) {
	$matchrule = "IndentedDot"; $result = $this->construct($matchrule, $matchrule, null);
	$_182 = NULL;
	do {
		$matcher = 'match_'.'Spaces'; $key = $matcher; $pos = $this->pos;
		$subres = ( $this->packhas( $key, $pos ) ? $this->packread( $key, $pos ) : $this->packwrite( $key, $pos, $this->$matcher(array_merge($stack, array($result))) ) );
		if ($subres !== FALSE) {
			$this->store( $result, $subres, "indent" );
		}
		else { $_182 = FALSE; break; }
		$_180 = NULL;
		do {
			$stack[] = $result; $result = $this->construct( $matchrule, "orphandot" ); 
			if (( $subres = $this->rx( '/\.\s?/' ) ) !== FALSE) {
				$result["text"] .= $subres;
				$subres = $result; $result = array_pop($stack);
				$this->store( $result, $subres, 'orphandot' );
			}
			else {
				$result = array_pop($stack);
				$_180 = FALSE; break;
			}
			$stack[] = $result; $result = $this->construct( $matchrule, "trailingtext" ); 
			if (( $subres = $this->rx( '/.* /' ) ) !== FALSE) {
				$result["text"] .= $subres;
				$subres = $result; $result = array_pop($stack);
				$this->store( $result, $subres, 'trailingtext' );
			}
			else {
				$result = array_pop($stack);
				$_180 = FALSE; break;
			}
			$_180 = TRUE; break;
		}
		while(0);
		if( $_180 === FALSE) { $_182 = FALSE; break; }
		$_182 = TRUE; break;
	}
	while(0);
	if( $_182 === TRUE ) { return $this->finalise($result); }
	if( $_182 === FALSE) { return FALSE; }
}




}
